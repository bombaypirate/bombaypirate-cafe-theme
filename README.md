# BombayPirate Cafe Theme

A full-site-editing WordPress theme for [bombaypirate.com](https://bombaypirate.com). Needs WordPress 6.6 or later. There is no build step.

See [design.md](design.md) for the design system.

## Install

Put the theme in `wp-content/themes/bombaypirate-cafe-theme`. Cloning gives you the right folder name:

```
git clone https://github.com/bombaypirate/bombaypirate-cafe-theme.git
```

Or zip that folder and upload it under Appearance › Themes › Add New › Upload. GitHub's own "Download ZIP" adds `-main` to the folder name, so rename the folder first.

## Set up

1. **Front page**: nothing to do. The café shows on the homepage whatever is set in Settings › Reading.
2. **Contact**: edit the Get in touch page and choose the **Contact** template. The form already on the page sits on the order slip.
3. **Archive**, **About** and **Photos**: pages with the slugs `archive`, `about` and `photos` pick up their templates by themselves.
   The pinboard shows entries from the site's own `photos` post type, using their featured images.
4. **Menu links** point at `/photos/`, `/about/`, `/get-in-touch/` and `/archive/`. Change them in Appearance › Editor.

## Using it on your own site

This theme was made for one blog, so a few things are personal to it. Change these in the Site Editor, or in `patterns/` before you install:

- **Profile links**: `cafe.php` and `elsewhere.php`
- **Name in the footer**: `footer.php`
- **Grinder categories**: `grinder.php`. Each links to a category by its slug.
- **Photo pinboard**: needs a post type with the slug `photos`, which the theme doesn't register.

## Edit the café

Open Appearance › Editor › Templates › Front Page.

Newer WordPress versions treat the counter as one pattern. Its words and links can be edited straight away from the sidebar. To move, add or remove blocks, click **Edit pattern** first.

- **Floating links**: open List View, select the grinder, mugs or moka pot, and its links appear. Edit them like any button.
- **Words on a drawing**: select it and use Lettering in the sidebar.
- **Pirate's line**: open the Footer part and select the boat.

## Files

```
theme.json        colours, fonts, sizes, spacing
style.css         paper folds, café scene, animations
functions.php     setup
templates/ parts/ patterns/
blocks/art/       the Cafe art block
assets/           drawings, fonts, script
```

## Licence

GPLv2 or later, see [LICENSE](LICENSE). Drawings were made for this theme. Caprasimo, Caveat Brush and Literata are under the SIL Open Font License 1.1, with licence texts in `assets/fonts`.
