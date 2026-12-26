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
 * Tests for the receive_exam web service authorization and parameter cleaning.
 *
 * @package   local_recibeexamen
 * @copyright 2026, Sergio Comerón <info@sergiocomeron.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 * @runTestsInSeparateProcesses
 */
class receive_exam_test extends \advanced_testcase {
    /** @var \stdClass Student whose exam is submitted. */
    private $student;

    /**
     * Prepare a student account used as the exam owner.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        $this->resetAfterTest();
        require_once($CFG->dirroot . '/local/recibeexamen/externallib.php');
        $this->student = $this->getDataGenerator()->create_user(['username' => 'examstudent']);
    }

    /**
     * Default valid web service parameters.
     *
     * @return array
     */
    private function valid_params(): array {
        return [
            'idusuldap' => 'examstudent',
            'asscodnum' => 1427,
            'vaccodnum' => 981,
            'gaccodnum' => 22241,
            'anyanyaca' => '2024-25',
            'tcocodalf' => 'FEB',
            'planomid1' => 'Plan de estudios ejemplo',
            'assnomid1' => 'Nombre de la asignatura ejemplo',
            'fechainicio' => '2025-04-10T09:00:00+02:00',
            'fechafin' => '2025-04-10T11:00:00+02:00',
            'sede' => 'Campus Madrid',
            'exacodnum' => 12345,
            'dniprs' => '12345678A',
        ];
    }

    /**
     * Populate $_FILES with a readable PDF for the current test.
     *
     * @param string $content File contents.
     * @return void
     */
    private function set_pdf_upload(string $content = "%PDF-1.4 exam"): void {
        $dir = make_request_directory();
        $path = $dir . '/examen.pdf';
        file_put_contents($path, $content);
        $_FILES['pdfdata'] = [
            'name' => 'examen.pdf',
            'type' => 'application/pdf',
            'tmp_name' => $path,
            'error' => UPLOAD_ERR_OK,
            'size' => strlen($content),
        ];
    }

    /**
     * Invoke the web service with the given parameter overrides.
     *
     * @param array $overrides Parameter overrides.
     * @return array
     */
    private function call_receive_exam(array $overrides = []): array {
        $params = array_merge($this->valid_params(), $overrides);
        return \local_recibeexamen_external::receive_exam(
            $params['idusuldap'],
            $params['asscodnum'],
            $params['vaccodnum'],
            $params['gaccodnum'],
            $params['anyanyaca'],
            $params['tcocodalf'],
            $params['planomid1'],
            $params['assnomid1'],
            $params['fechainicio'],
            $params['fechafin'],
            $params['sede'],
            $params['exacodnum'],
            $params['dniprs']
        );
    }

    public function test_student_cannot_receive_exam(): void {
        $this->setUser($this->student);
        $this->set_pdf_upload();

        $this->expectException(\required_capability_exception::class);
        $this->call_receive_exam();
    }

    public function test_authenticated_user_without_capability_cannot_receive_exam(): void {
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $this->set_pdf_upload();

        $this->expectException(\required_capability_exception::class);
        $this->call_receive_exam();
    }

    public function test_manager_can_queue_valid_pdf_with_accented_metadata(): void {
        global $DB;

        $managerrole = $DB->get_record('role', ['shortname' => 'manager'], '*', MUST_EXIST);
        $manager = $this->getDataGenerator()->create_user();
        role_assign($managerrole->id, $manager->id, \context_system::instance()->id);
        $this->setUser($manager);
        $this->set_pdf_upload("%PDF-1.4 contenido");

        $result = $this->call_receive_exam([
            'planomid1' => 'Grado en Psicología',
            'assnomid1' => 'Matemáticas I',
            'sede' => 'Collado Villalba',
        ]);

        $this->assertSame('queued', $result['status']);
        $this->assertNotEmpty($result['queueid']);

        $entry = $DB->get_record('local_recibeexamen_queue', ['id' => $result['queueid']], '*', MUST_EXIST);
        $stored = json_decode($entry->data, true);
        $this->assertSame('Grado en Psicología', $stored['planomid1']);
        $this->assertSame('Matemáticas I', $stored['assnomid1']);
        $this->assertSame('2024-25', $stored['anyanyaca']);
        $this->assertSame('2025-04-10T09:00:00+02:00', $stored['fechainicio']);
        $this->assertSame('examstudent', $stored['idusuldap']);
        $this->assertNotNull(queue_files::get($result['queueid']));
    }

    public function test_receive_exam_rejects_non_pdf_upload(): void {
        $this->setAdminUser();
        $this->set_pdf_upload('GIF89a not a pdf');

        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidpdf', 'local_recibeexamen'));
        $this->call_receive_exam();
    }

    public function test_parameters_preserve_exam_metadata_and_strip_tags(): void {
        $cleaned = \local_recibeexamen_external::validate_parameters(
            \local_recibeexamen_external::receive_exam_parameters(),
            [
                'idusuldap' => 'ExamStudent',
                'asscodnum' => 1427,
                'vaccodnum' => 981,
                'gaccodnum' => 22241,
                'anyanyaca' => '2024-25',
                'tcocodalf' => 'FEB',
                'planomid1' => 'Grado en Psicología',
                'assnomid1' => 'Matemáticas I',
                'fechainicio' => '2025-04-10T09:00:00+02:00',
                'fechafin' => '2025-04-10T11:00:00+02:00',
                'sede' => 'Campus Madrid',
                'exacodnum' => 12345,
                'dniprs' => '12345678A',
            ]
        );

        $this->assertSame('ExamStudent', $cleaned['idusuldap']);
        $this->assertSame('2024-25', $cleaned['anyanyaca']);
        $this->assertSame('FEB', $cleaned['tcocodalf']);
        $this->assertSame('Matemáticas I', $cleaned['assnomid1']);
        $this->assertSame('Campus Madrid', $cleaned['sede']);
        $this->assertSame('2025-04-10T09:00:00+02:00', $cleaned['fechainicio']);
        $this->assertSame('2025-04-10T11:00:00+02:00', $cleaned['fechafin']);
        $this->assertSame('12345678A', $cleaned['dniprs']);
        $this->assertSame('Grado en Psicología', $cleaned['planomid1']);
    }

    public function test_parameters_reject_html_in_text_fields(): void {
        $this->expectException(\invalid_parameter_exception::class);
        \local_recibeexamen_external::validate_parameters(
            \local_recibeexamen_external::receive_exam_parameters(),
            [
                'idusuldap' => 'examstudent',
                'asscodnum' => 1427,
                'vaccodnum' => 981,
                'gaccodnum' => 22241,
                'anyanyaca' => '2024-25',
                'tcocodalf' => 'FEB',
                'planomid1' => 'Grado en Psicología <script>alert(1)</script>',
                'assnomid1' => 'Matemáticas I',
                'fechainicio' => '2025-04-10T09:00:00+02:00',
                'fechafin' => '2025-04-10T11:00:00+02:00',
                'sede' => 'Campus Madrid',
                'exacodnum' => 12345,
                'dniprs' => '12345678A',
            ]
        );
    }

    public function test_service_definition_is_token_only_and_requires_capability(): void {
        global $CFG;

        $functions = [];
        $services = [];
        require($CFG->dirroot . '/local/recibeexamen/db/services.php');

        $definition = $functions['local_recibeexamen_receive_exam'];
        $this->assertArrayNotHasKey('ajax', $definition);
        $this->assertSame('local/recibeexamen:receiveexam', $definition['capabilities']);
        $this->assertSame('write', $definition['type']);
    }
}
