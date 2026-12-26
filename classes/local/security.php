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

namespace local_recibeexamen\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Shared request and output helpers for the exam queue UI.
 *
 * @package   local_recibeexamen
 * @copyright 2026, Sergio Comerón <info@sergiocomeron.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class security {
    /**
     * Escape a dynamic value for HTML output.
     *
     * @param mixed $value Raw value from the queue or request.
     * @param string $fallback Text used when the value is empty.
     * @return string HTML-safe text.
     */
    public static function escape_html($value, string $fallback = '-'): string {
        if ($value === null || $value === '') {
            return $fallback;
        }

        return s((string) $value);
    }

    /**
     * Reject GET mutations and require a valid sesskey.
     *
     * @return void
     */
    public static function require_post_sesskey(): void {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method !== 'POST') {
            throw new \moodle_exception('invalidrequestmethod', 'local_recibeexamen');
        }

        require_sesskey();
    }

    /**
     * Render the resend action as a POST form that includes the sesskey.
     *
     * @param int $queueid Queue entry id.
     * @param bool $enabled Whether the current user may resend receipts.
     * @return string HTML for the action control.
     */
    public static function render_resend_form(int $queueid, bool $enabled): string {
        if (!$enabled) {
            return \html_writer::tag('button', 'Enviar', [
                'class' => 'btn btn-secondary btn-sm',
                'disabled' => 'disabled',
                'title' => get_string('nopermissions', 'error'),
                'type' => 'button',
            ]);
        }

        $action = new \moodle_url('/local/recibeexamen/resend.php');
        $html = \html_writer::start_tag('form', [
            'method' => 'post',
            'action' => $action->out(false),
            'class' => 'd-inline',
        ]);
        $html .= \html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'id',
            'value' => $queueid,
        ]);
        $html .= \html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'sesskey',
            'value' => sesskey(),
        ]);
        $html .= \html_writer::tag('button', 'Enviar', [
            'type' => 'submit',
            'class' => 'btn btn-secondary btn-sm',
        ]);
        $html .= \html_writer::end_tag('form');

        return $html;
    }
}
