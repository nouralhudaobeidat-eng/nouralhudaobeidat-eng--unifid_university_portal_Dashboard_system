<?php
/**
 * Teacher Discussions - Index Page (Forums List)
 *
 * Purpose: Manage discussion forums for teacher's courses
 * Route: teacher.discussions.index (GET)
 * Controller: App\Http\Controllers\Teacher\DiscussionController@index
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Create forum button: Link to create return new forum
 * - Forums list: Card-based display with title, description, course, topic count
 * - Locked indicator: Show if forum is locked
 * - Empty state: If no forums exist
 *
 * Required Data Variables:
 * - $forums: Collection of DiscussionForum models for teacher's courses
 *
 * Dependencies:
 * - Routes: teacher.discussions.create-forum, teacher.discussions.forum
 * - Models: DiscussionForum, CourseOffering, Course
 * - Helpers: __(), route()
 */
