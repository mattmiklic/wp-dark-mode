# WP Dark Mode

An experimental admin plugin for WordPress 7.2. Activate it and change the system appearance with Posts open. The interface follows the browser's `prefers-color-scheme` preference immediately. Light mode uses the existing WordPress styles. The plugin has no settings and stores no preferences.

## Installation

Requires WordPress 7.2 or later and PHP 7.4 or later. The stylesheets are checked in and ready to use.

WP Dark Mode is distributed through [GitHub](https://github.com/mattmiklic/wp-dark-mode). From the repository root, create an installable ZIP.

```sh
git archive --format=zip --prefix=wp-dark-mode/ --output=wp-dark-mode.zip HEAD
```

In WordPress, go to **Plugins → Add Plugin → Upload Plugin**, upload `wp-dark-mode.zip`, and activate **WP Dark Mode**. Use the same command for updates so WordPress finds the existing `wp-dark-mode/` folder.

If you installed an earlier version under a different folder name, deactivate it before activating this version. Once the new version is active, remove the old copy.

## Screen support

Dark mode loads on recognized WordPress admin screens, including the post and site editors. Plugin admin pages, custom post types, custom taxonomies, and unknown screens keep their own appearance. The plugin skips all four stylesheets on those screens, so it leaves their colors, theme providers, and form controls alone.

A plugin can opt in a specific page with the `wp_dark_mode_enabled` filter. Replace the example ID with the page's actual screen ID.

```php
add_filter(
	'wp_dark_mode_enabled',
	static function ( $enabled, $screen ) {
		return $enabled || 'toplevel_page_example' === $screen->id;
	},
	10,
	2
);
```

The filter also receives the admin hook suffix as a third argument. Return `false` to skip a specific screen. This decision covers the entire page. Widgets, notices, and sidebars embedded in a supported screen can inherit its dark colors.

## How it works

The plugin uses color tokens from the [WordPress Design System](https://wordpress.org/design/) (WPDS). Each token describes what a color is for. For example, the Posts table and the editor sidebar both use `--wpds-color-background-surface-neutral` for their background.

The palette starts with the same two colors as [Storybook’s dark theme](https://github.com/WordPress/gutenberg/blob/trunk/storybook/addons/design-system-theme/constants.ts#L1-L9). The background is `#1e1e1e` and the primary color is `#3858e9`. `ThemeProvider` adjusts individual shades to meet different contrast requirements. That’s why a solid button has a deeper blue fill while an outline button uses a lighter blue for its text and border.

WordPress supplies the `wp-theme` stylesheet, and the editor already runs a root `ThemeProvider`. The plugin generates the palette ahead of time with `wp.theme.ThemeProvider` so React and PHP screens can share the same colors. At runtime, the plugin loads four admin stylesheets and runs no JavaScript.

- `palette.css` contains the provider's WPDS colors and compatibility variables. The generated properties use `!important` to take precedence over inline values on the document and nested providers only in dark mode.
- `admin.css` maps older WordPress screens, tables, forms, notices, and controls to semantic tokens.
- `editor.css` covers fixed colors in editor panels, toolbars, dialogs, and the command palette.
- `media.css` covers the Media Library and the shared media picker.

The public site and content iframe keep their own theme. Other plugins, alternate admin color schemes, and new editor UI may need additional rules. The dark palette uses the same primary seed across admin color schemes. The generated provider wrapper selectors and legacy color variables may need updating as Gutenberg evolves.

## Regenerate the palette

The checked-in palette was generated with WordPress 7.2 and Gutenberg 24.6.0.

1. Edit the two seeds in `tools/palette.js` if needed.
2. Run that script in a local block editor's browser console. It renders a detached provider, checks the color warnings, prints the CSS, and unmounts.
3. Replace `palette.css` with the printed CSS. Review any new or changed tokens when switching versions.
4. Check admin and editor screens under both system appearances. The generator checks the provider's color pairs. Hardcoded styles, icons, focus states, and overlays still need visual checks.

## Smoke test

- With Posts open, switch the system between light and dark. Check the table, Quick Edit, pagination, and keyboard focus.
- Open a post and switch again. Check the header, settings sidebar, inserter, list view, command palette, and media picker. The canvas should retain the site's styling.
- Check the Site Editor preview, Dashboard, Settings, Plugins, and Media Library, including a narrow viewport.
- Visit Jetpack Settings and another plugin's admin page under both appearances. Check that no `wp-dark-mode-` styles load. Verify that opting in one plugin screen leaves the others alone.
- Confirm that no plugin stylesheet loads on the public site and that there is no appearance control in the toolbar.

## License

[GNU General Public License v2.0 or later](LICENSE).
