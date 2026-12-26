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
 * Version metadata for the local_recibeexamen plugin.
 *
 * @package   local_recibeexamen
 * @copyright 2025, Sergio Comerón <info@sergiocomeron.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['courseid'] = 'Courseid';
$string['entrynotfound'] = 'Entrynotfound';
$string['errormissingcoursemodule'] = 'Errormissingcoursemodule';
$string['errormissingqueue'] = 'Errormissingqueue';
$string['exportcsv'] = 'Export Csv';
$string['id'] = 'Id';
$string['justificante_email_not_set'] = 'Justificante email not set';
$string['list'] = 'List';
$string['missingqueueid'] = 'Missingqueueid';
$string['onlytoday'] = 'Only today';
$string['pluginname'] = 'Recibe Examen';
$string['recibeexamen'] = 'Recibe Examen';
$string['recibeexamen:addinstance'] = 'Add a new Recibe Examen block';
$string['recibeexamen:myaddinstance'] = 'Add a new Recibe Examen block to My Moodle page';
$string['errorusernotfound'] = 'The specified user was not found.';
$string['errorcoursenotfound'] = 'The specified course was not found.';
$string['errorinvalidmodule'] = 'The specified module is invalid.';
$string['examreceivedsubject'] = 'Examen recibido';
$string['examreceivedmessage'] = 'Hola {username},

Tu examen para el curso "{coursename}" ha sido recibido correctamente. La tarea asociada es "{assignname}".

Gracias.';
$string['errorcannotemail'] = 'Failed to send email to the user.';
$string['recibeexamen:receiveexam'] = 'Receive scanned exams through the web service';
$string['recibeexamen:resendjustificantes'] = 'Resend receipts';
$string['recibeexamen:viewqueue'] = 'View list page';
$string['search'] = 'Search';
$string['searchexam'] = 'Searchexam';
$string['searchuser'] = 'Searchuser';
$string['sendreceipt'] = 'Send receipt upon completion';
$string['sendreceipt_help'] = 'If checked, a receipt will be sent automatically when the student completes this quiz.';
$string['enable_studentsend'] = 'Allow receipt of submissions for students';
$string['enable_studentsend_desc'] = 'If enabled, students will be able to receive submissions through this plugin.';
$string['justificante_email'] = 'Receipt email';
$string['justificante_email_desc'] = 'Email address to which the receipts sent by the students will be delivered.';
$string['status'] = 'Status';
$string['timecreated'] = 'Timecreated';
$string['userid'] = 'Userid';
$string['usernotfound'] = 'Usernotfound';
$string['statistics'] = 'Statistics';
$string['general_stats'] = 'General Statistics';
$string['time_stats'] = 'Time Statistics';
$string['frequent_exams'] = 'Most Frequent Exams';
$string['total_exams'] = 'Total exams';
$string['pending_exams'] = 'Pending';
$string['processed_exams'] = 'Completed';
$string['error_exams'] = 'Failed';
$string['today_exams'] = 'Today';
$string['last_week_exams'] = 'Last week';
$string['times'] = 'times';
$string['no_data'] = 'No data available';
$string['completed'] = 'completed';
$string['pending'] = 'pending';
$string['failed'] = 'failed';
$string['deletesubmission'] = 'Delete submission';
$string['confirmdeletesubmission'] = 'Are you sure you want to delete the submission for user {$a->user} in course "{$a->course}", assignment "{$a->assign}"? This action cannot be undone.';
$string['submissiondeleted'] = 'The submission has been deleted successfully.';
$string['nofileuploaded'] = 'No PDF file was uploaded.';
$string['filetoobig'] = 'The uploaded file exceeds the maximum allowed size.';
$string['uploadfailed'] = 'The uploaded file could not be stored.';
$string['invalidpdf'] = 'The uploaded file is not a valid PDF.';
$string['invalidrequestmethod'] = 'This action only accepts POST requests.';
$string['resendqueued'] = 'The receipt resend task has been queued successfully.';
$string['errorqueuenotfound'] = 'Queue entry not found.';
$string['errornotprocessed'] = 'This entry has not been processed yet. Only processed entries can be deleted.';
$string['errorassignnotfound'] = 'Assignment not found.';
$string['errorsubmissionnotfound'] = 'Submission not found.';
$string['delete'] = 'Delete';
$string['confirmdeletenosubmission'] = 'The submission for user {$a->user} has already been deleted from the assignment. Do you want to mark this queue entry as deleted?';
$string['datefrom'] = 'From date';
$string['dateto'] = 'To date';
$string['searchsede'] = 'Sede';
$string['allsedes'] = 'All sedes';
