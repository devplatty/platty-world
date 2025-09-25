=== Platty World ===
Contributors: platty
Tags: globe, 3d, interactive, world, map
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 7.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An interactive 3D globe with clickable and customizable points for WordPress.

== Description ==

Platty World transforms your WordPress site with an interactive 3D globe where you can add custom points of interest. Each point can have an associated link and custom size.

= Features =

* Admin interface to add, edit and remove points
* 3D visualization of planet Earth
* Clickable points with customizable links
* Adjustable size for each point
* Import and export data in JSON format
* Shortcode to insert the globe on any page or post
* Automatic globe rotation
* Fully responsive
* Fullscreen mode for better experience

= Usage =

Use the shortcode `[platty_world]` on any page or post to display the globe.

= Shortcode Parameters =

* `height` - Globe height (default: 500px)
* `width` - Globe width (default: 100%)
* `background_color` - Background color (default: #000011)
* `fullscreen` - Fullscreen mode (default: false)

= Example =

`[platty_world height="600px" width="100%" background_color="#000011" fullscreen="true"]`

== Installation ==

1. Upload the `platty-world` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to the 'Platty World' menu to add points
4. Use the `[platty_world]` shortcode on any page or post

== Frequently Asked Questions ==

= How do I add points to the globe? =

1. Navigate to Platty World in the WordPress admin menu
2. Fill out the "Add Point" form with the necessary information
3. Click "Save Point"

= Can I import/export points? =

Yes! On the admin page you can export all points in JSON format and import previously exported data.

= Does the plugin work on mobile devices? =

Yes, the plugin is fully responsive and works on mobile devices with WebGL support.

== Screenshots ==

1. Interactive 3D globe displayed on frontend
2. Admin page to manage points
3. Form to add new points
4. Globe fullscreen mode

== Changelog ==

= 1.0.0 =
* Initial release
* Interactive 3D globe
* Customizable points system
* Data import/export
* Configurable shortcode
* Fullscreen mode

== Upgrade Notice ==

= 1.0.0 =
Initial plugin release.
