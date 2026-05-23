<?php
/**
 * Page: Submit Grade Appeal
 *
 * Purpose: Display a form for submitting a return new grade appeal.
 * Allows students to select a grade, provide subject, description, justification, and upload attachments.
 *
 * Route: student.appeals.create (GET)
 *
 * Controller: App\Http\Controllers\Student\GradeAppealController@create
 *
 * Components on this page:
 * - Back navigation link
 * - Form with sections:
 *   - Grade selection dropdown (grouped by course)
 *   - Subject input (required)
 *   - Description textarea (required)
 *   - Student justification textarea (required)
 *   - Grade information inputs (current grade, requested grade)
 *   - File attachments upload
 * - Submit and Cancel buttons
 *
 * Required Data variables:
 * - $enrollments: Collection of Enrollment objects with grades
 * - $grade: Optional Grade object for pre-selection
 *
 * Dependencies:
 * - Routes: student.appeals.index, student.appeals.store
 * - Helpers: __(), route(), old()
 * - Relationships: Enrollment->offering->course, Enrollment->grades->assessment
 * - Flux UI components: flux:icon
 *
 * @package App\Views\Pages\Student\Appeals
 */
