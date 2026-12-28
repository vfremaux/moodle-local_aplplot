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
 * Lang file for local_aplplot
 *
 * @package local_aplplot
 * @author      Valery Fremaux (valery.fremaux@gmail.com)
 * @copyright   2026 Valery Fremaux (www.activeprolearn.com)
 * @license     https://www.gnu.org/copyleft/gpl.html GNU Public License
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$string['completionpercent'] = 'Completion: {$a}%';
$string['configdonutrenderercolors'] = 'JQPlot simple donut colors';
$string['configdonutrenderercolors_desc'] = 'Give an HTML color codes list, coma separated.';
$string['configenablelocalpdf_desc'] = 'Enables the use of the locally modified tcpdf library. This needs protecting the original lib/tcpdf lib from definition collision. Read the REDME.txt file for more information.';
$string['configgooglemapsapikey'] = 'Google Maps SKU API Key.';
$string['configgooglemapsapikey_desc'] = 'Google maps are now only available on pay per use mode. You must subscribe to Google API services to use maps.';
$string['configjqplotshadows'] = 'JQPlot graph shadows';
$string['configjqplotshadows_desc'] = 'If set, will put shadows on shapes and plit generators.';
$string['googlebadformat'] = 'Google bad response format';
$string['googledeniedservice'] = 'Google denied service. Reason : {$a}';
$string['missinggooglekey'] = 'Your Google Maps API key is empty. You may subscribe for a key at Google. See documentation https://developers.google.com/maps/documentation/javascript/get-api-key';
$string['pluginname'] = 'Extra plotting libraries for APL plugins';
$string['privacy:metadata'] = 'The Local APLPlot plugin does not store any personal data about any user.';
