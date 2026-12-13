=== Classic Dropdown for Flatsome ===
Contributors:      wolinka
Tags:              flatsome, dropdown, menu, navigation, multi-level menu
Requires at least: 6.0
Tested up to:      7.2
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Replaces the Flatsome theme's mega menu with a classic, multi-level dropdown that follows your Flatsome dropdown style settings.

== Description ==

Classic Dropdown for Flatsome turns the header menus of the Flatsome theme into a
classic dropdown: sub-menus open below their parent, and deeper levels open to the
side, level after level. Activate it and your existing menus switch over; the menu
structure stays as it is.

* **Multi-level dropdowns.** Nested menu items open as a clean hierarchy instead
  of the column-based mega menu layout.
* **Follows your Flatsome settings.** Background, border, radius, shadow, font
  size, light/dark text and uppercase text are read from Flatsome's own
  "Dropdown Style" Customizer section, so the dropdown matches the rest of your
  header.
* **Dropdown width setting.** Adds a "Dropdown Width (px)" setting to the same
  Customizer section.
* **On/off switch.** An "Enable Classic Dropdown" checkbox in the Customizer lets
  you go back to Flatsome's default menu without deactivating the plugin.
* **Mobile menu untouched.** Flatsome's off-canvas mobile menu and the vertical
  menu keep working exactly as before.
* **Stays inside the screen.** A sub-menu that would run off the right edge opens
  to the left instead.

= Requirements =

This plugin is an add-on for the [Flatsome](https://flatsome.uxthemes.com/) theme,
a commercial theme by UX-Themes. Flatsome (or a child theme of it) must be the
active theme. With any other theme the plugin does nothing and shows a notice on
the Plugins and Themes screens.

Classic Dropdown for Flatsome is an independent plugin. It is not affiliated with,
endorsed by or sponsored by UX-Themes. "Flatsome" is a trademark of its owner.

== Installation ==

1. Make sure the Flatsome theme (or a child theme of it) is active.
2. Install the plugin: Plugins > Add New, search for "Classic Dropdown for
   Flatsome", then activate it.
3. Optional: go to Appearance > Customize > Header > Dropdown Style to set the
   dropdown width or to switch the classic dropdown off.

== Frequently Asked Questions ==

= Does it work without the Flatsome theme? =

No. It only changes the menus of the Flatsome theme. With another theme active it
does nothing and shows a notice on the Plugins and Themes screens.

= Does it work with a Flatsome child theme? =

Yes.

= Where are the settings? =

In the Customizer, under Appearance > Customize > Header > Dropdown Style. The
plugin adds two settings there ("Enable Classic Dropdown" and "Dropdown Width")
and uses Flatsome's existing ones for colors, border, radius, shadow and text.

= Does it change the mobile menu? =

No. Flatsome's off-canvas mobile menu and the vertical menu are left as they are.

= Which menus are affected? =

All header menu locations of Flatsome that use dropdowns, such as the main menu,
the secondary menu and the top bar menu.

= Which Flatsome menu item settings are not used? =

The options Flatsome adds to each menu item are not applied in the header menus
while the classic dropdown is on: the dropdown design and size (full width,
container width, custom size), a UX Block shown as the dropdown, the "open on
click" behavior and the menu item icon. The settings themselves are kept, so they
work again when you switch the classic dropdown off or deactivate the plugin.

= What does it store, and what happens when I delete it? =

Only its two Customizer settings. They are removed when you delete the plugin from
the Plugins screen.

== Screenshots ==

1. A classic multi-level dropdown in the Flatsome header.
2. The plugin's settings in the Customizer, under Header > Dropdown Style.
3. Flatsome's own dropdown settings in the same section, which the classic dropdown follows.

== Changelog ==

= 1.0.0 =
* Initial release: classic multi-level dropdown for Flatsome header menus, styled
  from Flatsome's dropdown settings, with a width setting and an on/off switch.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
