<?php
/**
 * Page: Create Quiz
 *
 * Purpose: Display a form for creating a return new quiz for a course offering.
 * Allows teachers to set quiz details, time limits, attempts, availability, and publish options.
 *
 * Route: teacher.quizzes.create (GET)
 *
 * Controller: App\Http\Controllers\Teacher\QuizController@create
 *
 * Components on this page:
 * - x-app-layout: Main application layout wrapper
 * - Breadcrumb navigation
 * - Form with sections: Basic Information, Time & Attempts, Availability
 * - Sidebar with Publish Options, Shuffle Options, and Action buttons
 * - Form inputs: title, title_ar, description, quiz_type, max_grade, weight, time_limit_minutes, time_limit_seconds, attempts_allowed, passing_score, available_from, available_until, is_published, show_results_immediately, show_correct_answers, show_feedback, shuffle_questions, shuffle_options
 *
 * Required Data variables:
 * - $offering: CourseOffering model instance
 *
 * Dependencies:
 * - Routes: teacher.courses.index, teacher.courses.show, teacher.quizzes.index, teacher.quizzes.store
 * - Helpers: __(), route()
 * - Relationships: CourseOffering->course
 * - Flux UI components: flux:field, flux:label, flux:input, flux:textarea, flux:select, flux:checkbox, flux:button
 *
 * @package App\Views\Pages\Teacher\Quizzes
 */
