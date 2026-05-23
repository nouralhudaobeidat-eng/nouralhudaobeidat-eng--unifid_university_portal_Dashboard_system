<?php
/**
 * Admin Academic Standings - Create Page
 *
 * Purpose: Form to manually create a return new academic standing record
 * Route: admin.academic-standings.create (GET)
 * Controller: App\Http\Controllers\Admin\AcademicStandingController@create
 *
 * Components:
 * - x-app-layout: Main application layout
 * - Create form: Form with student, standing, type, dates, reason, notes
 *
 * Required Data Variables:
 * - $semesters: Collection of Semester models
 * - $standingOptions: Array of standing type options
 * - $standingTypes: Array of standing type categories
 *
 * Dependencies:
 * - Routes: admin.academic-standings.index, admin.academic-standings.store
 * - Models: User (students with role), Semester
 * - Helpers: __(), route()
 */
