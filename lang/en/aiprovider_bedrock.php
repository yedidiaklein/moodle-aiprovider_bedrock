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

/**
 * Strings for component aiprovider_bedrock, language 'en'.
 *
 * @package    aiprovider_bedrock
 * @copyright  2025 Davide Ferro <dferro@meeplesrl.it>, Angelo Calò <acalo@meeplesrl.it>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['accesskeyid'] = 'AWS Access Key ID';
$string['accesskeyid_help'] = 'The AWS Access Key ID used to authenticate with Amazon Bedrock.';
$string['action:explain_text:model'] = 'AI model';
$string['action:explain_text:model_help'] = 'The Amazon Bedrock model ID or inference profile ID used to explain the provided text.';
$string['action:explain_text:systeminstruction'] = 'System instruction';
$string['action:explain_text:systeminstruction_help'] = 'This instruction is sent to the AI model along with the user\'s prompt. Editing this instruction is not recommended unless absolutely required.';
$string['action:generate_image:model'] = 'AI model';
$string['action:generate_image:model_help'] = 'The model used to generate images from user prompts.';
$string['action:generate_text:model'] = 'AI model';
$string['action:generate_text:model_help'] = 'The Amazon Bedrock model ID or inference profile ID used to generate the text response. Cross-region inference profiles start with "eu.", "us." or "global.".';
$string['action:generate_text:systeminstruction'] = 'System instruction';
$string['action:generate_text:systeminstruction_help'] = 'This instruction is sent to the AI model along with the user\'s prompt. Editing this instruction is not recommended unless absolutely required.';
$string['action:summarise_text:model'] = 'AI model';
$string['action:summarise_text:model_help'] = 'The model used to summarise the provided text.';
$string['action:summarise_text:systeminstruction'] = 'System instruction';
$string['action:summarise_text:systeminstruction_help'] = 'This instruction is sent to the AI model along with the user\'s prompt. Editing this instruction is not recommended unless absolutely required.';
$string['error:emptyresponse'] = 'Amazon Bedrock returned no text. Response: {$a}';
$string['error:failedprocessimage'] = 'Failed to process image: {$a}';
$string['error:noimagedata'] = 'No image data found in the response';
$string['error:unknownerror'] = 'Unknown error';
$string['pluginname'] = 'Amazon Bedrock API provider';
$string['privacy:metadata'] = 'The Amazon Bedrock API provider plugin does not store any personal data.';
$string['privacy:metadata:aiprovider_bedrock:externalpurpose'] = 'This information is sent to the Amazon Bedrock API in order for a response to be generated. Your AWS account settings may change how Amazon stores and retains this data. No user data is explicitly sent to Amazon or stored in Moodle LMS by this plugin.';
$string['privacy:metadata:aiprovider_bedrock:model'] = 'The model used to generate the response.';
$string['privacy:metadata:aiprovider_bedrock:numberimages'] = 'When generating images the number of images used in the response.';
$string['privacy:metadata:aiprovider_bedrock:prompttext'] = 'The user entered text prompt used to generate the response.';
$string['privacy:metadata:aiprovider_bedrock:responseformat'] = 'When generating images the format of the response.';
$string['region'] = 'AWS Region';
$string['region_help'] = 'The AWS Region where Amazon Bedrock service is available (e.g., eu-west-1, us-east-1, us-west-2).';
$string['secretaccesskey'] = 'AWS Secret Access Key';
$string['secretaccesskey_help'] = 'The AWS Secret Access Key used to authenticate with Amazon Bedrock.';
$string['useiamrole'] = 'Use the EC2 instance IAM role';
$string['useiamrole_help'] = 'Use the AWS credentials available to the server instead of an access key and secret: the IAM role attached to the EC2 instance (instance profile), an ECS/EKS task role or the AWS environment variables. The role must allow bedrock:InvokeModel for the configured models.';
