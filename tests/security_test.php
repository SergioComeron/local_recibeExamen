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

namespace local_recibeexamen;

use local_recibeexamen\local\security;
use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();

/**
 * Tests for HTML escaping and resend CSRF protection helpers.
 *
 * @package   local_recibeexamen
 * @copyright 2026, Sergio Comerón <info@sergiocomeron.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(security::class)]
class security_test extends \advanced_testcase {
    public function test_escape_html_neutralises_script_payloads(): void {
        $this->resetAfterTest();

        $payload = '<script>alert(1)</script>';
        $escaped = security::escape_html($payload);

        $this->assertSame(s($payload), $escaped);
        $this->assertStringNotContainsString('<script>', $escaped);
        $this->assertStringContainsString('&lt;script&gt;', $escaped);
    }

    public function test_escape_html_preserves_accented_exam_metadata(): void {
        $this->resetAfterTest();

        $this->assertSame('Matemáticas I', security::escape_html('Matemáticas I'));
        $this->assertSame('Campus Málaga', security::escape_html('Campus Málaga'));
        $this->assertSame('-', security::escape_html(null));
        $this->assertSame('-', security::escape_html(''));
    }

    public function test_require_post_sesskey_rejects_get(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_POST['sesskey'] = sesskey();

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidrequestmethod', 'local_recibeexamen'));
        security::require_post_sesskey();
    }

    public function test_require_post_sesskey_rejects_post_without_sesskey(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $_SERVER['REQUEST_METHOD'] = 'POST';
        unset($_POST['sesskey']);
        unset($_GET['sesskey']);

        $this->expectException(\moodle_exception::class);
        security::require_post_sesskey();
    }

    public function test_require_post_sesskey_accepts_post_with_sesskey(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST['sesskey'] = sesskey();

        security::require_post_sesskey();
        $this->assertTrue(true);
    }

    public function test_resend_form_uses_post_and_includes_sesskey(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = security::render_resend_form(42, true);

        $this->assertStringContainsString('method="post"', $html);
        $this->assertStringContainsString('name="sesskey"', $html);
        $this->assertStringContainsString('value="' . sesskey() . '"', $html);
        $this->assertStringContainsString('name="id"', $html);
        $this->assertStringContainsString('value="42"', $html);
        $this->assertStringContainsString('/local/recibeexamen/resend.php', $html);
        $this->assertStringNotContainsString('method="get"', $html);
    }

    public function test_resend_form_disabled_without_capability(): void {
        $this->resetAfterTest();

        $html = security::render_resend_form(7, false);

        $this->assertStringContainsString('disabled', $html);
        $this->assertStringNotContainsString('<form', $html);
    }

    public function test_listado_and_resend_sources_use_escaping_and_post(): void {
        global $CFG;

        $listado = file_get_contents($CFG->dirroot . '/local/recibeexamen/listado.php');
        $resend = file_get_contents($CFG->dirroot . '/local/recibeexamen/resend.php');
        $table = file_get_contents($CFG->dirroot . '/local/recibeexamen/recibeexamen_queue_table.php');

        $this->assertStringContainsString('security::escape_html', $listado);
        $this->assertStringContainsString('security::render_resend_form', $listado);
        $this->assertStringNotContainsString("new moodle_url('/local/recibeexamen/resend.php', ['id' => \$record->id])", $listado);

        $this->assertStringContainsString('security::require_post_sesskey', $resend);
        $this->assertStringContainsString('security::render_resend_form', $table);
        $this->assertStringNotContainsString("new moodle_url('/local/recibeexamen/resend.php', ['id' => \$row->id])", $table);
    }
}
