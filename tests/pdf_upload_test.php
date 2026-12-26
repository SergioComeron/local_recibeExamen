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

use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();

/**
 * Tests for PDF upload validation.
 *
 * @package   local_recibeexamen
 * @copyright 2026, Sergio Comerón <info@sergiocomeron.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(pdf_upload::class)]
class pdf_upload_test extends \advanced_testcase {
    /**
     * Write a temporary file and return a $_FILES-like array.
     *
     * @param string $content File contents.
     * @param int $error PHP upload error code.
     * @return array
     */
    private function make_upload(string $content, int $error = UPLOAD_ERR_OK): array {
        $dir = make_request_directory();
        $path = $dir . '/upload.bin';
        file_put_contents($path, $content);

        return [
            'name' => 'examen.pdf',
            'type' => 'application/octet-stream',
            'tmp_name' => $path,
            'error' => $error,
            'size' => strlen($content),
        ];
    }

    public function test_accepts_pdf_with_magic_header_regardless_of_mime(): void {
        $this->resetAfterTest();

        $file = $this->make_upload("%PDF-1.7\n%âãÏÓ\nvalid exam pdf");
        $this->assertSame($file['tmp_name'], pdf_upload::validate($file));
    }

    public function test_rejects_missing_upload(): void {
        $this->resetAfterTest();

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('nofileuploaded', 'local_recibeexamen'));
        pdf_upload::validate([]);
    }

    public function test_rejects_upload_error(): void {
        $this->resetAfterTest();

        $file = $this->make_upload('%PDF-1.4 content', UPLOAD_ERR_PARTIAL);
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('nofileuploaded', 'local_recibeexamen'));
        pdf_upload::validate($file);
    }

    public function test_rejects_non_pdf_content(): void {
        $this->resetAfterTest();

        $file = $this->make_upload('<html>not a pdf</html>');
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidpdf', 'local_recibeexamen'));
        pdf_upload::validate($file);
    }

    public function test_rejects_oversized_file(): void {
        $this->resetAfterTest();

        $file = $this->make_upload('%PDF-1.4 content');
        $file['size'] = pdf_upload::MAX_BYTES + 1;
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('filetoobig', 'local_recibeexamen'));
        pdf_upload::validate($file);
    }
}
