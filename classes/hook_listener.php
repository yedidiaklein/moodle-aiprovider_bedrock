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

use core_ai\hook\after_ai_provider_form_hook;

/**
 * Hook listener adding the Amazon Bedrock fields to the AI provider instance form.
 *
 * @package    aiprovider_bedrock
 * @copyright  2025 Davide Ferro <dferro@meeplesrl.it>, Angelo Calò <acalo@meeplesrl.it>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_listener {
    /**
     * Add the AWS credential and region fields to the provider instance form.
     *
     * @param after_ai_provider_form_hook $hook The hook to add to the AI instance setup.
     */
    public static function set_form_definition_for_aiprovider_bedrock(after_ai_provider_form_hook $hook): void {
        if ($hook->plugin !== 'aiprovider_bedrock') {
            return;
        }
        $mform = $hook->mform;

        // Use the EC2 instance role (AWS default credential chain) instead of static keys.
        $mform->addElement('advcheckbox', 'useiamrole', get_string('useiamrole', 'aiprovider_bedrock'));
        $mform->addHelpButton('useiamrole', 'useiamrole', 'aiprovider_bedrock');
        $mform->setDefault('useiamrole', 0);

        // Keys are only required without the IAM role. Validated server side, since hidden fields can't be required.
        $needkeys = empty($mform->getSubmitValue('useiamrole'));

        $mform->addElement('text', 'accesskeyid', get_string('accesskeyid', 'aiprovider_bedrock'), ['size' => 32]);
        $mform->setType('accesskeyid', PARAM_TEXT);
        $mform->addHelpButton('accesskeyid', 'accesskeyid', 'aiprovider_bedrock');
        $mform->hideIf('accesskeyid', 'useiamrole', 'checked');

        $mform->addElement('passwordunmask', 'secretaccesskey', get_string('secretaccesskey', 'aiprovider_bedrock'),
            ['size' => 32]);
        $mform->addHelpButton('secretaccesskey', 'secretaccesskey', 'aiprovider_bedrock');
        $mform->hideIf('secretaccesskey', 'useiamrole', 'checked');

        if ($needkeys) {
            $mform->addRule('accesskeyid', get_string('required'), 'required', null, 'server');
            $mform->addRule('secretaccesskey', get_string('required'), 'required', null, 'server');
        }

        $mform->addElement('text', 'region', get_string('region', 'aiprovider_bedrock'), ['size' => 20]);
        $mform->setType('region', PARAM_ALPHANUMEXT);
        $mform->setDefault('region', 'eu-west-1');
        $mform->addHelpButton('region', 'region', 'aiprovider_bedrock');
        $mform->addRule('region', get_string('required'), 'required', null, 'client');
    }
}
