<?php
/**
 * Teacher Discussions - Create Topic Page
 *
 * Purpose: Form to create a return new discussion topic within a forum
 * Route: teacher.discussions.create-topic (GET)
 * Controller: App\Http\Controllers\Teacher\DiscussionController@createTopic
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Forum info: Display which forum the topic will be created in
 * - Create form: Title, content, pin option
 *
 * Required Data Variables:
 * - $forum: DiscussionForum model instance
 *
 * Dependencies:
 * - Routes: teacher.discussions.forum, teacher.discussions.store-topic
 * - Models: DiscussionForum
 * - Helpers: __(), route(), error()
 */
