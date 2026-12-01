<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace aiprovider_bedrock;

use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Credentials\CredentialProvider;
use Aws\Exception\AwsException;
use core\http_client;
use core_ai\aiactions\responses\response_base;
use core_ai\process_base;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Abstract class for Bedrock processors.
 *
 * @package    aiprovider_bedrock
 * @copyright  2025 Davide Ferro <dferro@meeplesrl.it>, Angelo Calò <acalo@meeplesrl.it>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class abstract_processor extends process_base {
    /**
     * Get the Bedrock client.
     *
     * @return BedrockRuntimeClient
     */
    protected function get_bedrock_client(): BedrockRuntimeClient {
        $config = $this->provider->config;
        $region = $config['region'] ?? '';

        $clientconfig = [
            'version' => 'latest',
            'region' => $region,
        ];

        if (!empty($config['useiamrole'])) {
            // AWS default credential chain: EC2 instance profile (IAM role), ECS/EKS task role or environment.
            $clientconfig['credentials'] = CredentialProvider::defaultProvider();
        } else {
            $clientconfig['credentials'] = [
                'key' => $config['accesskeyid'] ?? '',
                'secret' => $config['secretaccesskey'] ?? '',
            ];
        }

        return new BedrockRuntimeClient($clientconfig);
    }

    /**
     * Get the model (Bedrock model ID or inference profile ID) configured for this action.
     *
     * @return string
     */
    protected function get_model(): string {
        return $this->get_action_settings()['model'] ?? '';
    }

    /**
     * Get the settings of this action in this provider instance.
     *
     * @return array
     */
    protected function get_action_settings(): array {
        return $this->provider->actionconfig[$this->action::class]['settings'] ?? [];
    }

    /**
     * Get the system instructions.
     *
     * @return string
     */
    protected function get_system_instruction(): string {
        return $this->get_action_settings()['systeminstruction'] ?? $this->action::get_system_instruction();
    }

    /**
     * Create the request parameters to send to the Bedrock API.
     *
     * @param string $userid The user id.
     * @return array The request parameters to send to the Bedrock API.
     */
    abstract protected function create_request_params(
        string $userid,
    ): array;

    /**
     * Handle a successful response from the external AI api.
     *
     * @param array $response The response from the Bedrock API.
     * @return array The processed response.
     */
    abstract protected function handle_api_success(array $response): array;

    /**
     * Query the AI API using the Bedrock client.
     *
     * @return array The response from the API.
     */
    protected function query_ai_api(): array {
        try {
            $userid = $this->provider->generate_userid($this->action->get_configuration('userid'));
            $client = $this->get_bedrock_client();
            $model = $this->get_model();
            $params = $this->create_request_params($userid);

            $result = $client->invokeModel([
                'modelId' => $model,
                'body' => json_encode($params),
                'contentType' => 'application/json',
                'accept' => 'application/json',
            ]);

            // Cast the stream to string: it rewinds first, unlike getContents().
            $body = (string) $result->get('body');
            $response = json_decode($body, true);
            if (!is_array($response)) {
                return [
                    'success' => false,
                    'errorcode' => 502,
                    'error' => 'invalidresponse',
                    'errormessage' => get_string('error:emptyresponse', 'aiprovider_bedrock',
                        \core_text::substr($body, 0, 500)),
                ];
            }
            $result = $this->handle_api_success($response);
            if (!empty($result['success']) && empty($result['model'])) {
                // Moodle 5.x logs the model used for each AI action.
                $result['model'] = $model;
            }
            return $result;

        } catch (AwsException $e) {
            // E.g. AccessDeniedException, ValidationException (bad model ID), ThrottlingException.
            return [
                'success' => false,
                'errorcode' => $e->getStatusCode() ?: 500,
                'error' => $e->getAwsErrorCode() ?: get_class($e),
                'errormessage' => $e->getAwsErrorMessage() ?: $e->getMessage(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'errorcode' => (int) $e->getCode() ?: 500,
                'error' => get_class($e),
                'errormessage' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle an error from the external AI api.
     *
     * @param array $errorinfo The error information.
     * @return array The error response.
     */
    protected function handle_api_error(array $errorinfo): array {
        return [
            'success' => false,
            'errorcode' => $errorinfo['code'] ?? 500,
            'error' => (string) ($errorinfo['error'] ?? 'error'),
            'errormessage' => $errorinfo['message'] ?? get_string('error:unknownerror', 'aiprovider_bedrock'),
        ];
    }
}
