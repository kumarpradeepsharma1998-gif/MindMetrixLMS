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
 * MindMetrix theme functions.
 *
 * @package   theme_mindmetrix
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Return the MindMetrix palette as SCSS variables.
 *
 * @param theme_config $theme The theme configuration.
 * @return string
 */
function theme_mindmetrix_get_pre_scss($theme) {
    return '$primary: #2563EB;'
        . '$success: #16A34A;'
        . '$body-bg: #FAFBFC;'
        . '$body-color: #0F172A;';
}
