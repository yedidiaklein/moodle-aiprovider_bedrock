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

use core_ai\form\action_settings_form;

/**
 * Amazon Bedrock AI provider.
 *
 * Settings live in the provider instance ($this->config) and its action settings ($this->actionconfig).
 * Rate limiting is handled by the core provider base class.
 *
 * @package    aiprovider_bedrock
 * @copyright  2025 Davide Ferro <dferro@meeplesrl.it>, Angelo Calò <acalo@meeplesrl.it>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider extends \core_ai\provider {
    #[\Override]
    public static function get_action_list(): array {
        return [
            \core_ai\aiactions\generate_text::class,
            \core_ai\aiactions\generate_image::class,
            \core_ai\aiactions\summarise_text::class,
            \core_ai\aiactions\explain_text::class,
        ];
    }

    #[\Override]
    public static function get_action_settings(
        string $action,
        array $customdata = [],
    ): action_settings_form|bool {
        $actionname = substr($action, (strrpos($action, '\\') + 1));
        $customdata['actionname'] = $actionname;
        $customdata['action'] = $action;
        $customdata['providername'] = 'aiprovider_bedrock';
        if (in_array($actionname, ['generate_text', 'summarise_text', 'explain_text'])) {
            return new form\action_generate_text_form(customdata: $customdata);
        } else if ($actionname === 'generate_image') {
            return new form\action_generate_image_form(customdata: $customdata);
        }
        return false;
    }

    #[\Override]
    public static function get_action_setting_defaults(string $action): array {
        $form = static::get_action_settings($action);
        return $form ? $form->get_defaults() : [];
    }

    #[\Override]
    public function is_provider_configured(): bool {
        if (empty($this->config['region'])) {
            return false;
        }
        return !empty($this->config['useiamrole'])
            || (!empty($this->config['accesskeyid']) && !empty($this->config['secretaccesskey']));
    }
}
