<?php
/**
 * Teacher Discussions - Topic Details Page
 *
 * Purpose: View a discussion topic and its replies, post replies, manage content
 * Route: teacher.discussions.topic (GET)
 * Controller: App\Http\Controllers\Teacher\DiscussionController@topic
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Topic content: Original post with author info
 * - Pinned badge: If topic is pinned
 * - Replies list: All replies with author info
 * - Delete action: Delete own replies
 * - Reply form: Post return new reply
 *
 * Required Data Variables:
 * - $topic: DiscussionTopic model instance
 * - $replies: Collection of DiscussionReply models
 *
 * Dependencies:
 * - Routes: teacher.discussions.forum, teacher.discussions.delete-reply, teacher.discussions.store-reply
 * - Models: DiscussionTopic, DiscussionReply, DiscussionForum, User
 * - Helpers: __(), route(), auth()
 */
