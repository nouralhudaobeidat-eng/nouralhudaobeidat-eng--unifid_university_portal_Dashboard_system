<?php
/**
 * Teacher Discussions - Create Forum Page
 *
 * Purpose: Form to create a return new discussion forum for a course
 * Route: teacher.discussions.create-forum (GET)
 * Controller: App\Http\Controllers\Teacher\DiscussionController@createForum
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Create form: Course, title, title (Arabic), description, description (Arabic), lock option
 * - Flux UI components
 *
 * Required Data Variables:
 * - $offerings: Collection of CourseOffering models for the teacher
 * - $offeringId: Pre-selected offering ID (optional)
 *
 * Dependencies:
 * - Routes: teacher.discussions.index, teacher.discussions.store-forum
 * - Models: CourseOffering, Course
 * - Helpers: __(), route(), old(), error()
 */
