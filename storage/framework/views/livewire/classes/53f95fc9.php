<?php
/**
 * Admin Academic Standings - Index Page
 *
 * Purpose: Display paginated list of all academic standings with filtering, sorting, and bulk actions
 * Route: admin.academic-standings.index (GET)
 * Controller: App\Http\Controllers\Admin\AcademicStandingController@index
 *
 * Components:
 * - x-app-layout: Main application layout
 * - Filter form: Filter by standing type, active status, student name
 * - Data table: Display standings with student info, GPA, status
 * - Action buttons: Calculate all, Export, Create return new
 *
 * Required Data Variables:
 * - $standings: Paginated collection of AcademicStanding models
 * - $standingOptions: Array of standing type options
 *
 * Dependencies:
 * - Routes: admin.academic-standings.calculate-all, admin.academic-standings.export, admin.academic-standings.create, admin.users.show
 * - Helpers: __(), route(), request()
 * - Relationships: $standing->student (User), $standing->student->user_id
 */
