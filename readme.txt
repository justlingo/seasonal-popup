=== Seasonal Popup ===
Contributors: justlingo
Donate link: https://justlingo.com
Tags: popup, seasonal, animation, visitor-tracking, conversion
Requires at least: 5.0
Tested up to: 6.9
Stable tag: 1.0.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create beautiful animated seasonal popups with multiple triggers and customizable animations. Perfect for promotions and seasonal campaigns.

== Description ==

Seasonal Popup is a WordPress plugin that lets you create stunning animated popups with seasonal themes. Perfect for promoting seasonal sales, holidays, and special offers.

= Features =

* **30+ Seasonal Icons** - Choose from Christmas, Halloween, Easter, Valentine's Day, and more themes
* **5 Beautiful Animations** - Falling, Fade In, Slide from Left/Right, and Scale Up effects
* **Multiple Triggers** - Show popups on page load, exit intent, or after a delay
* **Visitor Tracking** - Track how many times each visitor sees the popup and limit displays
* **Full Customization** - Customize headline, text, button, colors, and more
* **Responsive Design** - Works perfectly on mobile, tablet, and desktop
* **No External Dependencies** - Pure WordPress plugin with no API calls
* **Complete Cleanup** - All data is removed when you uninstall

= Animations =

* **Falling** - Icons fall from top with gentle wobble (inspired by natural falling motion)
* **Fade In** - Smooth opacity transition for professional look
* **Slide from Left** - Dynamic entry from left side
* **Slide from Right** - Dynamic entry from right side
* **Scale Up** - Playful grow-from-center with bounce effect

= Seasonal Themes =

* **Winter** - Snowflakes, Christmas trees, Santa, gifts, candy canes
* **Spring** - Flowers, butterflies, rainbows, Easter eggs
* **Summer** - Sun, ice cream, fireworks, beach themes
* **Fall** - Pumpkins, ghosts, candy, fall leaves
* **General** - Hearts, stars, sparkles for year-round use

= Trigger Options =

* **Page Load** - Show popup immediately when visitor arrives
* **Exit Intent** - Show when visitor moves mouse toward close button
* **After Delay** - Show popup after specified number of seconds

= Display Control =

* Show on all pages or specific pages only
* Limit how many times each visitor sees the popup
* Uses IP + User Agent for visitor identification
* No cookies required

== Installation ==

1. Upload the `seasonal-popup` folder to `/wp-content/plugins/`
2. Activate the plugin through the WordPress admin
3. Go to Dashboard → Seasonal Popup to configure
4. Enable the popup and customize your content
5. Choose your seasonal icon and animation
6. Set your trigger type and display options
7. Save and enjoy!

== Frequently Asked Questions ==

= Will this slow down my site? =

No. The plugin is lightweight and only loads necessary scripts on the frontend.

= How does visitor tracking work? =

The plugin uses a hash of the visitor's IP address and User Agent string to identify unique visitors. This is stored in the database and doesn't require cookies.

= Can I customize the popup appearance? =

Yes! You can customize:
* Headline and body text
* Background image
* Button text and URL
* All colors (background, text, button)
* Icon emoji
* Animation type
* Trigger behavior

= What happens when I uninstall? =

All plugin data, options, and database tables are completely removed when you uninstall the plugin.

= Can I use this for multiple popups? =

Currently, this version supports one popup. Future versions may add multiple popup support.

= Do I need to configure anything else? =

No. Just enable the popup, customize your content, and save. The plugin handles the rest.

== Changelog ==

= 1.0.1 =
* Fixed: AJAX handler registration for proper database tracking
* Fixed: Style enqueue now uses correct wp_enqueue_scripts hook
* Fixed: Link href attributes preserved in popup text content
* Fixed: Max views now uses higher of localStorage and database counts
* Added: Settings link on Plugins page
* Improved: Text domain now uses literal string for translation compatibility

= 1.0.0 =
* Initial release
* 30+ seasonal icons
* 5 animation styles
* 3 trigger types
* Visitor tracking with database
* Full customization options
* Responsive design
* Complete cleanup on uninstall

== Upgrade Notice ==

= 1.0.1 =
Bug fixes for AJAX tracking, link preservation, and improved max views enforcement.

= 1.0.0 =
Initial release of Seasonal Popup

== Screenshots ==

1. Admin settings page - Easy configuration interface
2. Popup preview - See how your popup looks
3. Icon selection - Choose from 30+ seasonal icons
4. Animation options - 5 different animation styles
5. Trigger settings - Page load, exit intent, or delay options

== Support ==

For issues, feature requests, or support, please visit [JustLingo.com](https://justlingo.com).

== License ==

This plugin is licensed under the GPLv2 or later. See the LICENSE file for details.

== Disclaimer ==

This plugin is provided "as is" without any warranty. The author is not responsible for any issues or damages caused by this plugin.

== Privacy Policy ==

This plugin stores a hashed (SHA-256) combination of visitor IP addresses and User Agent strings to track popup view counts. This is used solely to enforce the "max views per visitor" feature.

**Data Collection:**
* IP Address (hashed, not stored in plain text)
* User Agent string (hashed, not stored in plain text)
* View count per visitor

**Data Storage:**
* All data is stored locally in your WordPress database
* No data is sent to external servers
* No cookies are used

**Data Removal:**
* All plugin data is completely removed when you uninstall the plugin
* This includes the database table and all stored options

This plugin does NOT:
* Send any data to external servers
* Use cookies or browser fingerprinting beyond the hash
* Collect or store email addresses (the email field is display-only)
* Share any data with third parties
* Track users across different websites
