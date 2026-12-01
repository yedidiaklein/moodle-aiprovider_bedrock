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
 * Strings for component aiprovider_bedrock, language 'it'.
 *
 * @package    aiprovider_bedrock
 * @copyright  2025 Davide Ferro <dferro@meeplesrl.it>, Angelo Calò <acalo@meeplesrl.it>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['accesskeyid'] = 'ID chiave di accesso AWS';
$string['accesskeyid_help'] = 'L\'ID chiave di accesso AWS utilizzato per autenticarsi con Amazon Bedrock.';
$string['action:generate_image:model'] = 'Modello IA';
$string['action:generate_image:model_help'] = 'Il modello utilizzato per generare immagini dai prompt degli utenti.';
$string['action:generate_text:model'] = 'Modello IA';
$string['action:generate_text:model_help'] = 'Il modello utilizzato per generare la risposta testuale. I modelli cross-region inference richiedono "us." o "eu." all\'inizio.';
$string['action:generate_text:systeminstruction'] = 'Istruzione di sistema';
$string['action:generate_text:systeminstruction_help'] = 'Questa istruzione viene inviata al modello IA insieme al prompt dell\'utente. Si sconsiglia di modificare questa istruzione a meno che non sia assolutamente necessario.';
$string['action:summarise_text:model'] = 'Modello IA';
$string['action:summarise_text:model_help'] = 'Il modello utilizzato per riassumere il testo fornito.';
$string['action:summarise_text:systeminstruction'] = 'Istruzione di sistema';
$string['action:summarise_text:systeminstruction_help'] = 'Questa istruzione viene inviata al modello IA insieme al prompt dell\'utente. Si sconsiglia di modificare questa istruzione a meno che non sia assolutamente necessario.';
$string['error:failedprocessimage'] = 'Impossibile elaborare l\'immagine: {$a}';
$string['error:noimagedata'] = 'Nessuna informazione sull\'immagine trovata nella risposta';
$string['error:unknownerror'] = 'Errore sconosciuto';
$string['pluginname'] = 'Provider API Amazon Bedrock';
$string['privacy:metadata'] = 'Il plugin provider API Amazon Bedrock non memorizza alcun dato personale.';
$string['privacy:metadata:aiprovider_bedrock:externalpurpose'] = 'Queste informazioni vengono inviate all\'API Amazon Bedrock per generare una risposta. Le impostazioni del tuo account AWS possono modificare il modo in cui Amazon memorizza e conserva questi dati. Nessun dato utente viene esplicitamente inviato ad Amazon o memorizzato in Moodle LMS da questo plugin.';
$string['privacy:metadata:aiprovider_bedrock:model'] = 'Il modello utilizzato per generare la risposta.';
$string['privacy:metadata:aiprovider_bedrock:numberimages'] = 'Durante la generazione delle immagini, il numero di immagini utilizzate nella risposta.';
$string['privacy:metadata:aiprovider_bedrock:prompttext'] = 'Il prompt di testo inserito dall\'utente utilizzato per generare la risposta.';
$string['privacy:metadata:aiprovider_bedrock:responseformat'] = 'Durante la generazione delle immagini, il formato della risposta.';
$string['region'] = 'Regione AWS';
$string['region_help'] = 'La regione AWS dove il servizio Amazon Bedrock è disponibile (es., eu-west-1, us-east-1, us-west-2).';
$string['secretaccesskey'] = 'Chiave di accesso segreta AWS';
$string['secretaccesskey_help'] = 'La chiave di accesso segreta AWS utilizzata per autenticarsi con Amazon Bedrock.';
$string['useiamrole'] = 'Usa il ruolo IAM dell\'istanza EC2';
$string['useiamrole_help'] = 'Usa le credenziali del ruolo IAM associato a questa istanza EC2 invece delle chiavi di accesso AWS. Moodle deve essere in esecuzione su EC2 e il ruolo deve consentire l\'invocazione dei modelli Amazon Bedrock configurati.';
