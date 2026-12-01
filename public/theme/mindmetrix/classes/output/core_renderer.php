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

namespace theme_mindmetrix\output;

defined('MOODLE_INTERNAL') || die();

/**
 * MindMetrix theme renderer.
 *
 * @package   theme_mindmetrix
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {

    /**
     * Return the site logo, falling back to the MindMetrix theme logo.
     *
     * @param int|null $maxwidth Maximum width.
     * @param int|null $maxheight Maximum height.
     * @return \moodle_url|false
     */
    public function get_logo_url($maxwidth = null, $maxheight = 200) {
        return parent::get_logo_url($maxwidth, $maxheight) ?: $this->image_url('logo', 'theme');
    }

    /**
     * Return the compact site logo, falling back to the MindMetrix theme logo.
     *
     * @param int|null $maxwidth Maximum width.
     * @param int|null $maxheight Maximum height.
     * @return \moodle_url|false
     */
    public function get_compact_logo_url($maxwidth = 300, $maxheight = 300) {
        return parent::get_compact_logo_url($maxwidth, $maxheight) ?: $this->image_url('logo', 'theme');
    }
}
