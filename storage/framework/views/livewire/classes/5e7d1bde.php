<?php
/**
 * Student Discussions - Topic Details Page
 *
 * Purpose: View a discussion topic and its replies, post return new replies
 * Route: student.discussions.topic (GET)
 * Controller: App\Http\Controllers\Student\DiscussionController@topic
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Back navigation: Return to forum
 * - Topic header: Title, views count
 * - Original post: Author info, content, timestamps
 * - Topic badges: Pinned, locked status
 * - Replies section: List of replies with author info and content
 * - Best answer badge: Highlight best answer
 * - Reply form: Form to post new reply (if not locked)
 * - Edit/Delete actions: Own replies only
 * - Pagination: Paginated replies
 *
 * Required Data Variables:
 * - $topic: DiscussionTopic model instance
 * - $replies: Paginated collection of DiscussionReply models
 *
 * Dependencies:
 * - Routes: student.discussions.forum, student.discussions.edit-reply, student.discussions.destroy-reply, student.discussions.store-reply
 * - Models: DiscussionTopic, DiscussionReply, DiscussionForum, User
 * - Helpers: __(), route(), auth()
 */
