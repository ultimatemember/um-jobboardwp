=== Ultimate Member - JobBoardWP integration ===
Author URI: https://ultimatemember.com/
Plugin URI: https://wordpress.org/plugins/um-jobboardwp/
Contributors: ultimatemember, nsinelnikov, champsupertramp
Tags: job, job board, job listing, bookmarks, profile tabs
Requires PHP: 7.2
Requires at least: 6.9
Tested up to: 7.2
Stable tag: 1.1.0
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.txt
Requires UM core at least: 2.15.0

Integrates Ultimate Member with JobBoardWP listings plugin

== Description ==

Ultimate Member - JobBoardWP integration is an easy to use and lightweight plugin that enables you to add integration between job board functionality and user profiles to your website.

= Features: =

* User Profile tab with the user's posted jobs;
* User Profile tab with the jobs dashboard (visible to the profile owner only);
* Account page tab with the jobs dashboard;

= Integrations with other Ultimate Member extensions: =

The integrations with other Ultimate Member extensions are included in these extensions. Please keep them updated to the latest versions.

Ultimate Member - Social Activity

* Social Activity post about a posted job;
* Social Activity post about a filled job;

Ultimate Member - Private Messages

* Messages button for the job author near the "Apply for job" button in an individual job post;

Ultimate Member - Real-time Notifications

* Notification when your job is approved;
* Notification when your job is expired;

Ultimate Member - User Bookmarks

* Bookmark icon in the jobs list;

Ultimate Member - Verified Users

* Only verified users can apply for jobs;

= Admin features: =

The plugin makes it easy for you to manage settings from the wp-admin.

Ultimate Member - JobBoardWP integration

* Show account tab with the jobs dashboard ( Ultimate Member > Settings > General > Account );
* Show profile tabs with the user's jobs list and jobs dashboard ( Ultimate Member > Settings > Appearance > Profile Menu generally, and for every role in Ultimate Member > User Roles > Edit > JobBoardWP metabox );

Ultimate Member - Social Activity

* Checkboxes to enable/disable activity posts regarding jobs in Ultimate Member > Settings > Extensions > Social Activity

Ultimate Member - Private Messages

* "Display messages button in individual job post" option in Ultimate Member > Settings > Extensions > Private Messaging

Ultimate Member - Real-time Notifications

* Notifications templates in Ultimate Member > Settings > Extensions > Notifications

Ultimate Member - Verified Users

* "Restrict job applications to verified users only" option in Ultimate Member > Settings > Extensions > Verified Users

= Documentation & Support =

Got a problem or need help with Ultimate Member - JobBoardWP? Head over to our [documentation](https://docs.ultimatemember.com/category/1573-jobboardwp) and perform a search of the knowledge base. If you can’t find a solution to your issue then you can create a topic on the [support forum](https://wordpress.org/support/plugin/um-jobboardwp/).

== Installation ==

1. Activate the plugin
2. That's it. Go to Ultimate Member > Settings > General > Account to customize the account tab, and to Ultimate Member > Settings > Appearance > Profile Menu to customize the profile tabs
3. For more details, please visit the official [Documentation](https://docs.ultimatemember.com/category/1573-jobboardwp) page.

== Screenshots ==

1. Screenshot 1
2. Screenshot 2
3. Screenshot 3
4. Screenshot 4

== Changelog ==

= Important: Please update to Ultimate Member 2.15.0 before updating the extension =

= 1.1.0: December xx, 2026 =

* Added: Site Health information about the extension settings and the "JobBoardWP" user role settings
* Added: Sanitizing of the extension settings and the "JobBoardWP" user role settings on save
* Fixed: Job titles in the JobBoardWP job expiration reminder emails are no longer replaced with the Ultimate Member restricted content title (requires JobBoardWP 1.3.4)
* Tweak: The "Jobs Dashboard" account tab setting moved from Ultimate Member > Settings > Extensions > JobBoardWP to Ultimate Member > Settings > General > Account
* Tweak: Integrations with the Ultimate Member - Social Activity, Private Messages, Real-time Notifications, User Bookmarks and Verified Users extensions moved to these extensions. Please update them to the latest versions to keep the JobBoardWP features
* Tweak: The extension isn't loaded and shows an admin notice when JobBoardWP is older than 1.3.4
* Tweak: Late escaping of the "Jobs" and "Job dashboard" profile tabs content
* Tweak: Removed the legacy translations loading. Translations are loaded by WordPress
* Tweak: Removed the `do_shortcode()` fallback for WordPress versions older than 5.4
* Tweak: Code refactoring based on the WordPress Coding Standards. The `um_ext\um_jobboardwp\core\*` classes are replaced with the `um_ext\um_jobboardwp\admin\*`, `um_ext\um_jobboardwp\common\*` and `um_ext\um_jobboardwp\frontend\*` classes
* Tweak: License changed to GPLv3
* Updated: Minimum required versions: WordPress 6.9, PHP 7.2, Ultimate Member 2.15.0, JobBoardWP 1.3.4

= 1.0.9: November 14, 2024 =

* Fixed: "Load textdomain just in time" issue

= 1.0.8: April 29, 2024 =

* Tweak: Added Ultimate Member and JobBoardWP as required plugins

= 1.0.7: October 11, 2023 =

* Updated: Dependencies versions based on the recent changes for `UM()->frontend()->enqueue()::get_suffix();`

= 1.0.6: August 23, 2023 =

* Fixed: the "Bookmark" button is hidden if the role setting "Enable bookmark feature?" is turned off

= 1.0.5: May 30, 2023 =

* Added: Jobs Dashboard tab to Ultimate Member profile

= 1.0.4: August 17, 2022 =

* Fixed: Exclude expired and filled bookmarks from query if needed

= 1.0.3: February 9, 2022 =

* Fixed: Extension settings structure

= 1.0.2: December 20, 2021 =

* Added: The social activity post about creating a new user after job submission
* Fixed: Account tab "Jobs Dashboard" responsibility
* Fixed: Applying the job if the user isn't logged in but applying is available only for verified users
* Fixed: Bookmark link visibility for not logged in users
* Fixed: Verifying users after registration when post a job
* Fixed: Displaying a message button if UM: Private Messages is disabled

= 1.0.1: August 31, 2020 =

* Fixed: Fatal errors when Ultimate Member extensions are deactivated

= 1.0.0: August 11, 2020 =

* Initial Release

== Upgrade Notice ==

= 1.1.0 =
This version requires Ultimate Member 2.15.0, WordPress 6.9, PHP 7.2 and JobBoardWP 1.3.4. Integrations with Social Activity, Private Messages, Real-time Notifications, User Bookmarks and Verified Users moved to these extensions: please update them too.
