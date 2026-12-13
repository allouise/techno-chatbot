=== Plugin Name ===
Plugin Name: Techno Chatbot
Requires at least: 3.0.1
Tested up to: 7.1.4
Stable tag: 1.4.0

Techno Chatbot is a real-time chatbot and live chat system built as a WordPress plugin by Technodream Webdesign. It allows automated bot responses and seamless transfer to human administrators for live chat.

== Description ==

Techno Chatbot is a real-time chatbot and live chat system built as a WordPress plugin by Technodream Webdesign. It allows automated bot responses and seamless transfer to human administrators for live chat.

The system is designed to be lightweight, secure, and scalable for customer interaction on WordPress websites.

== Features ==

* Automated chatbot responses
* Real-time live chat with administrators
* Bot-to-admin transfer capability
* WebSocket-based real-time messaging
* Chat session management
* Admin online/offline detection
* Message history saving
* Secure AJAX communication
* Input sanitization and nonce validation
* Responsive chat interface
* Rate limiting for message saving

== Tech Stack ==

= Backend =
* PHP (WordPress Plugin)
* MySQL
* WordPress AJAX API

= Frontend =
* JavaScript (Vanilla JS)
* HTML5
* CSS3

= Realtime Server =
* Node.js
* Socket.IO
* WebSockets

== Security ==

The system includes the following security measures:

* WordPress nonce verification
* Input sanitization before saving
* HTML tag stripping from messages
* Rate limiting per IP address
* Secure WebSocket authentication
* Token-based connection validation

== Customization ==

You can customize the following components:

* Chatbot response logic
* Chat UI appearance
* Admin dashboard behavior
* Message storage logic
* Transfer rules and escalation behavior

== Changelog ==
= 1.4.0 =
* Fixed questions with greeting intent keywords still returns greeting answer

= 1.3.21 =
* Fixed Manage Mass Recrawl OpenAI secret error

= 1.3.2 =
* Changed send tracker email verbiage

= 1.3.1 =
* Fixed Showing HTML codes in history
* Fixed Showing wrong span date in history
* Fixed Mass Crawl doesnt stop when ai embedding fails

= 1.3.0 =
* Test with Wordpress 7.1.4
* Fixed typing cursor to be always at the bottom

= 1.2.9 =
* Passed app license status to licensing 
* Fixed chatbot reply bubble link text color
* Fixed dashboard if multilanguage = 0 then show disabled
* Email techno admin if expired ai assistance
* Controls for AI Answer caching
* Removal of private page linking for AI replies
* Improved error logging for crawling posts
* Added bulk re-crawl
* Added ai embedding for FAQ

= 1.2.8 =
* Fixed capability restriction for Manage bulk crawl

= 1.2.7 =
* Removed test error logs

= 1.2.6 =
* Remvoal of Fix for issues on pages loaded with js
* Created separate function for sending tracker email from create_conversation function to lighten the load
* Helper for extracting admin emails
* Disallow autocomplete in License Tab
* Removed Unused postmetas
* Added AI Database post list column and grouping
* Added Custom AI Prompt
* Added AI Custom Setting thresholds
* Added AI answer to add links
* Added Outdated column and view to see w/c AI db post is outdated
* Fixed Package capability issue package one cant access live chat
* Fixed Chatbot Disabled showing in dashboard

= 1.2.5 =
* Added show chatbot on specific pages only
* Fix for issues on pages loaded with js
* Added how to enable browser notification PDF

= 1.2.4 =
* Updated package names
* Updated admin labels
* Added notification for Follow up request
* Fixed history too long unnamed chats

= 1.2.3 =
* Auto Open Feature

= 1.2.2 =
* Inquiry Reports Label Update
* Inquiry Tracker Settings & Notification 

= 1.2.1 =
* Added Inquiry Reports

= 1.2.0 =
* Fixed bug AI being disabled when threshold is reached

= 1.1.9 =
* Fixed bug infinite notification if AI assistance limit goes 0

= 1.1.8 =
* Allowed Support role to bypass woocommerce prevent redirect

= 1.1.7 =
* Language translation limitations

= 1.1.6 =
* Language translation

= 1.1.5 =
* Added remaining allowance api

= 1.1.4 =
* Licensing limit & fixes
* Fix js issues for other plans
* Added Intent Greetings 
* Allowed file upload in AI Knowdlegebase (pdf and txt)
* Added Techno Chatbot Home Dashboard Reporting

= 1.1.3 =
* Fixes

= 1.1.2 =
* Fixes

= 1.1.1 =
* Added Socket connect js handler for connection error due to missing sid
* Fixed js error

= 1.1.0 =
* MAJOR RELEASE
* Adjusted DB structure
* Adjusted public php & js
* Adjusted admin php & js

= 1.0.9 =
* Fix on socket connection
* Improved socket connection
* Improved AI token
* Added AI Response caching
* Added AI assistance limit

= 1.0.8 =
* Fixed Licensing Page

= 1.0.7 =
* Added Dashboard Chat history
* Improved Admin JS files init
* Added history deletion
* Added history export
* Added new end chat option for admin - for idle customer
* Show other contact options if websocket server goes down
* Show alert if websocket goes off for admin

= 1.0.6 =
* Fixed responsive Css
* Added admin email notification for live transfer request

= 1.0.5 =
* Updated text defaults
* Fixed Css

= 1.0.4 =
* Fixed Licensing capabilities

= 1.0.3 =
* Fixed AI Prompt for no response
* Updated chatbot default replies
* Fixed Licensing

= 1.0.2 =
* Updated default message
* Made the FAQ answer field WYSIWYG
* Allowed chatbot return bot answer with HTML

= 1.0.1 =
* Test Updater release

= 1.0.0 =
* Initial release