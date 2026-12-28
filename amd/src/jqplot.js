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
 * All common setup needed when using jqplot graphs into a moodle page.
 *
 * @copyright  2022 Valery Fremaux - www.activeprolearn.com
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @module     local_aplplot/jqplot
 */
define(['jquery'], function($) {

    /**
     * Common AMD wrapper for jqplot initialisation.
     *
     * jqplot itself is loaded as a traditional jQuery plugin (non-AMD) via
     * $PAGE->requires->jquery_plugin().  Moodle outputs those <script> tags
     * before the inline RequireJS block, but the AMD callback for THIS module
     * can still fire before those scripts execute (RequireJS resolves the
     * ['jquery'] dependency immediately and may call init() synchronously).
     *
     * Therefore this module no longer calls $.jqplot.config directly.
     * The enablePlugins flag is set by a js_init_code() call in
     * local_aplplot\jqplot::require_jqplot_libs(), which runs inside the
     * footer inline <script> block — after all jquery_plugin() tags.
     *
     * This module is kept for backward compatibility only.
     */
    var jqplotcommon = {

        /**
         * @deprecated Use require_jqplot_libs() on the PHP side.
         * Kept for backwards compatibility; safe to call but a no-op because
         * $.jqplot may not be available yet when this AMD callback fires.
         */
        init: function() {
            // Guard: $.jqplot is loaded as a traditional script and may not
            // yet be attached to jQuery when this AMD callback executes.
            if (typeof $.jqplot !== 'undefined') {
                $.jqplot.config.enablePlugins = true;
            }
        }
    };

    return jqplotcommon;

});