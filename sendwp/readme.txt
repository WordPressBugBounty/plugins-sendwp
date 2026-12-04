=== SendWP ===
Contributors: sendwpteam, kbjohnson90, krmoorhouse, nahuelmahe, mrpritchett
Donate Link: https://sendwp.com
Tags: forms, email, transactional
Requires at least: 5.1
Tested up to: 7.1
Requires PHP: 8.2
Stable Tag: 1.4.13
License: GPLv2 or later

Say hello to the easy solution to transactional email in WordPress.

== Description ==

When this plugin is installed, you’ll be able to sign up for the [SendWP](https://sendwp.com/?utm_source=wordpress-org&utm_medium=promo-link&utm_campaign=readme&utm_content=sendwp) service from the SendWP menu page. Once you’re signed up, all your WordPress emails will be routed through sendwp.com. We know that sending all your email through a third-party can be scary, so please can check out our privacy policy and terms and conditions.

When you click Connect, the plugin also tells SendWP how it was installed (from the plugin directory, by another plugin or your host, or from a sendwp.com download), so we know how sites find SendWP. Nothing is sent until you connect.

== Installation ==

1. Install and activate SendWP.
1. Visit the SendWP admin menu page.
1. Click on the "Connect" button.

== Frequently asked questions ==

Q. Is the SendWP service free?
A. No. SendWP is a paid service.

Q. Does this plugin work without signing up for the SendWP service?
A. No. This plugin only serves to connect you to the SendWP service, so if you don’t use the service, the plugin doesn’t have anything to do.

== Upgrade Notice ==

= 1.4.13 =

* Asks once for a WordPress.org review after your first email sends.

= 1.4.12 =

* Connecting tells SendWP how the plugin was installed.

= 1.4.11 =

* SendWP now needs PHP 8.2 or later. Check your site's PHP version before updating.

= 1.4.10 =

* Tells you when this site needs to reconnect to SendWP to keep sending.

== Changelog ==

= 1.4.13 =

* After this site's first email goes through SendWP, admins see a one-time note asking for a WordPress.org review. Leave a review or No thanks closes it for good.

= 1.4.12 =

* Connecting to SendWP now says how the plugin was installed: from the plugin directory, by another plugin, a theme or your host, a zip upload, or a sendwp.com download.

= 1.4.11 =

* SendWP now needs PHP 8.2 or later, and is tested up to WordPress 7.1.
* Clears a PHP 8.4 deprecation notice from the bundled TrustedLogin library.
* Fixes a PHP warning logged on each check of the connection to SendWP.

= 1.4.10 =

* Shows a notice asking you to reconnect when SendWP no longer recognises this site's security key, so email keeps sending.

= 1.4.9 =

* Bug fixes and improvements.

= 1.4.7 =

* Behind the scenes udpates preparing for new features.

= 1.4.6 =

* Fixes issue for some users with our new support process library.

= 1.4.5 =

* Fixes a few bugs.

= 1.4 =

* Adds trusted login as a better way to give support access to investigate issues
