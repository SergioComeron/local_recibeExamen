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

defined('MOODLE_INTERNAL') || die();

/**
 * Validates PDF uploads received by the exam intake web service.
 *
 * @package   local_recibeexamen
 * @copyright 2026, Sergio Comerón <info@sergiocomeron.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pdf_upload {
    /** @var int Maximum accepted upload size in bytes (100 MB). */
    public const MAX_BYTES = 104857600;

    /** @var string PDF magic header required at the start of the file. */
    public const MAGIC_HEADER = '%PDF-';

    /**
     * Validate an uploaded PDF and return its temporary path.
     *
     * Checks the PHP upload error, size, that the file arrived via HTTP upload,
     * and that the content starts with the PDF magic header. MIME type is not
     * required so valid PDFs from different generators are accepted.
     *
     * @param array $file One entry from $_FILES.
     * @return string Temporary path of the validated upload.
     */
    public static function validate(array $file): string {
        if (empty($file) || !isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new \moodle_exception('nofileuploaded', 'local_recibeexamen');
        }

        if (empty($file['tmp_name']) || !isset($file['size']) || (int) $file['size'] <= 0) {
            throw new \moodle_exception('nofileuploaded', 'local_recibeexamen');
        }

        if ((int) $file['size'] > self::MAX_BYTES) {
            throw new \moodle_exception('filetoobig', 'local_recibeexamen');
        }

        if (!self::is_http_upload($file['tmp_name'])) {
            throw new \moodle_exception('uploadfailed', 'local_recibeexamen');
        }

        self::assert_pdf_header($file['tmp_name']);

        return $file['tmp_name'];
    }

    /**
     * Confirm that the file begins with the PDF magic header.
     *
     * @param string $path Readable filesystem path.
     * @return void
     */
    public static function assert_pdf_header(string $path): void {
        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            throw new \moodle_exception('uploadfailed', 'local_recibeexamen');
        }

        $header = fread($handle, strlen(self::MAGIC_HEADER));
        fclose($handle);

        if ($header !== self::MAGIC_HEADER) {
            throw new \moodle_exception('invalidpdf', 'local_recibeexamen');
        }
    }

    /**
     * Whether the path is a real HTTP upload.
     *
     * PHPUnit cannot create genuine uploaded files, so readable test files are
     * accepted only while PHPUNIT_TEST is defined.
     *
     * @param string $tmpname Temporary upload path.
     * @return bool
     */
    protected static function is_http_upload(string $tmpname): bool {
        if (is_uploaded_file($tmpname)) {
            return true;
        }

        return defined('PHPUNIT_TEST') && PHPUNIT_TEST && is_readable($tmpname);
    }
}
