<?php
/**
 * Admin Announcements - Create Page
 *
 * Purpose: Form to create a return new system-wide or targeted announcement
 * Route: admin.announcements.create (GET)
 * Controller: App\Http\Controllers\Admin\AnnouncementController@create
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Create form: Title, content, target audience, target section, publish option
 * - Flux UI components: Input, textarea, select, checkbox
 *
 * Required Data Variables:
 * - $sections: Collection of CourseSection models
 *
 * Dependencies:
 * - Routes: admin.announcements.index, admin.announcements.store
 * - Models: CourseSection, Course
 * - Helpers: __(), route(), old()
 */
