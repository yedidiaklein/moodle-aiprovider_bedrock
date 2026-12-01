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
 * Upgrade steps for aiprovider_bedrock.
 *
 * @package    aiprovider_bedrock
 * @copyright  2025 Davide Ferro <dferro@meeplesrl.it>, Angelo Calò <acalo@meeplesrl.it>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the plugin.
 *
 * @param int $oldversion The version we are upgrading from.
 * @return bool
 */
function xmldb_aiprovider_bedrock_upgrade($oldversion): bool {
    global $DB;

    if ($oldversion < 2026120100) {
        // Moodle 5.0+ uses provider instances: convert the Moodle 4.5 plugin settings into one instance.
        $old = get_config('aiprovider_bedrock');
        $hasold = !empty($old->region) || !empty($old->accesskeyid) || !empty($old->useiamrole);
        $exists = $DB->record_exists('ai_providers', ['provider' => \aiprovider_bedrock\provider::class]);
        if ($hasold && !$exists) {
            $name = get_string('pluginname', 'aiprovider_bedrock');
            $config = [
                'aiprovider' => \aiprovider_bedrock\provider::class,
                'name' => $name,
                'useiamrole' => (int) !empty($old->useiamrole),
                'accesskeyid' => $old->accesskeyid ?? '',
                'secretaccesskey' => $old->secretaccesskey ?? '',
                'region' => $old->region ?? 'eu-west-1',
                'enableglobalratelimit' => $old->enableglobalratelimit ?? 0,
                'globalratelimit' => $old->globalratelimit ?? 100,
                'enableuserratelimit' => $old->enableuserratelimit ?? 0,
                'userratelimit' => $old->userratelimit ?? 10,
            ];
            $textmodel = 'eu.anthropic.claude-sonnet-4-6';
            $actionconfig = [
                'core_ai\aiactions\generate_text' => [
                    'enabled' => (bool) ($old->generate_text ?? true),
                    'settings' => [
                        'model' => $old->action_generate_text_model ?? $textmodel,
                        'systeminstruction' => $old->action_generate_text_systeminstruction
                            ?? get_string('action_generate_text_instruction', 'core_ai'),
                    ],
                ],
                'core_ai\aiactions\generate_image' => [
                    'enabled' => (bool) ($old->generate_image ?? true),
                    'settings' => [
                        'model' => $old->action_generate_image_model ?? 'amazon.nova-canvas-v1:0',
                    ],
                ],
                'core_ai\aiactions\summarise_text' => [
                    'enabled' => (bool) ($old->summarise_text ?? true),
                    'settings' => [
                        'model' => $old->action_summarise_text_model ?? $textmodel,
                        'systeminstruction' => $old->action_summarise_text_systeminstruction
                            ?? get_string('action_summarise_text_instruction', 'core_ai'),
                    ],
                ],
                'core_ai\aiactions\explain_text' => [
                    'enabled' => true,
                    'settings' => [
                        'model' => $old->action_generate_text_model ?? $textmodel,
                        'systeminstruction' => get_string('action_explain_text_instruction', 'core_ai'),
                    ],
                ],
            ];

            // Upgrade code must not use the AI manager, insert the record directly (as core did in 5.0).
            $DB->insert_record('ai_providers', (object) [
                'name' => $name,
                'provider' => \aiprovider_bedrock\provider::class,
                'enabled' => (int) !empty($old->enabled),
                'config' => json_encode($config),
                'actionconfig' => json_encode($actionconfig),
            ]);
        }

        upgrade_plugin_savepoint(true, 2026120100, 'aiprovider', 'bedrock');
    }

    return true;
}
