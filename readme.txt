=== ClutchScope Tournament Planner ===
Contributors: odenwebfinance
Tags: calculator, planning, shortcode
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.3
License: MIT
License URI: https://opensource.org/license/mit/

Generate round-robin pairings for 2–32 teams, with byes and an optional reversed second leg.

== Description ==

Add [clutchscope_tournament_planner] to a Shortcode block, page or post.
Pairings only: no venues, start times, rankings or balanced home/away runs. A and B identify pairings rather than home and away. Use 2–32 unique team names.

Calculations take place in the visitor's browser. The plugin makes no external requests and creates no cookies, local storage, database records or telemetry. Your ordinary website hosting can still log page visits. Downloaded results remain on the visitor's device unless they share them.

The optional related-site link is off by default. To display it, use [clutchscope_tournament_planner show_link="yes"]. Multiple widgets on one page work independently. Local CSS follows the visitor's light/dark preference. JavaScript is required.

Project website: [ClutchScope — esports news and tournament coverage](https://clutchscope.com/). No subscription or service account is required.

== Installation ==

1. Upload the release ZIP through Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Place [clutchscope_tournament_planner] in a Shortcode block and publish the page.

== Frequently Asked Questions ==

= Does the plugin send entered information anywhere? =

No. All computation is local to the browser, and no values are saved by this plugin. Reloading the page resets entered information.

= Is the related-site link mandatory? =

No. It is absent by default and appears only when the page author sets show_link="yes".

= Does it need access to the service API? =

No. It is a standalone planning tool, not a connection to a private backend.

== Screenshots ==

1. Calculator in a light theme.
2. Mobile layout in a dark theme.

== Changelog ==

= 1.0.3 =
* Tested with WordPress 7.2; corrected WordPress contributor username.

= 1.0.2 =
* Use distinctive product prefixes to prevent conflicts with other plugins.


= 1.0.1 =
* Keep visitor text in readonly result fields so WordPress emoji rendering cannot make external image requests.

= 1.0.0 =
* Initial standalone WordPress release.
