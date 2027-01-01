# BombayPirate Cafe Theme

![The front page: a yellow café wall with a paper boat marked Cafe and a board of photos. On the counter are a hand grinder, a menu card, three mugs and a moka pot.](screenshot.png)

BombayPirate Cafe is a playful, folded-paper theme built around a small café counter, created for Aditya's blog, [bombaypirate.com](https://bombaypirate.com). It's a fully working block theme, and every template can be edited in the WordPress Site Editor.

The front page is the café, and you find your way around by tapping things on the counter.

- **Grinder:** turns, then floats up links to categories.
- **Menu card:** takes you to the ten latest posts.
- **Mugs:** fill, steam and show profile links.
- **Moka pot:** opens its lid for About and Contact.
- **Photo board:** opens the photo pinboard.
- **Cafe boat:** raises a sunflower.

On every page, a pirate in a paper boat sails across as you scroll. He raises his flag at halfway.

## Requirements

- WordPress 6.6 or later, tested up to 7.2
- PHP 7.4 or later

There is no build step and nothing else to install. Fonts are bundled with the theme.

## Install

1. On this page, click **Code › Download ZIP** and unzip it.
2. Rename the folder from `bombaypirate-cafe-theme-main` to `bombaypirate-cafe-theme`.
3. Zip that folder again.
4. In WordPress, go to **Appearance › Themes › Add New › Upload Theme**, choose the zip, and activate it.

If you use Git, clone it straight into `wp-content/themes`. The folder name will already be right.

```
git clone https://github.com/bombaypirate/bombaypirate-cafe-theme.git
```

## Set up

1. **Front page:** nothing to do. The café shows on the homepage whatever is set in Settings › Reading.
2. **About, Archive and Photos:** create pages with the slugs `about`, `archive` and `photos`. Each picks up its template by itself.
3. **Contact:** create a page with the slug `get-in-touch`, add your form to it, and choose the **Contact** template.
4. **Photo pinboard:** this lists a post type with the slug `photos`, which the theme doesn't register. Each photo needs a featured image for the board and the picture in its content.

Using different page addresses? Change the links in the header, footer and front page.

## Make it yours

The theme was made for one blog, so change these first. Use the Site Editor, or edit the files in `patterns/` before you install.

| What | File |
| --- | --- |
| Profile links | `cafe.php`, `elsewhere.php` |
| Name in the footer | `footer.php` |
| Grinder categories, linked by slug | `grinder.php` |
| Line of text on the wall | `cafe.php` |

## Edit the café

Go to **Appearance › Editor › Templates › Front Page**.

- **Links:** open List View and select the grinder, mugs or moka pot. Its links appear, and you can edit them like any button.
- **Words on a drawing:** select it and use **Lettering** in the sidebar.
- **Pirate's line:** open the Footer part and select the boat.

Newer WordPress versions treat the counter as one pattern. You can edit its words and links straight away. To move, add or remove blocks, click **Edit pattern** first.

## Templates

Front page, index, full archive, single page, single page without a title, single post, about, contact, photo pinboard, single photo, categories and dates, search, and 404. The 404 page has a broken espresso machine.

Colours, type sizes, components and the rules behind them are in [design.md](design.md).

## Files

| Path | What it holds |
| --- | --- |
| `theme.json` | Colours, fonts, sizes and spacing |
| `style.css` | Paper folds, the café scene and animations |
| `functions.php` | Setup |
| `templates/`, `parts/`, `patterns/` | Pages and their sections |
| `blocks/art/` | The Cafe art block, which prints the drawings |
| `assets/` | Drawings, fonts and the script |

## Licence

GPLv2 or later, see [LICENSE](LICENSE). Drawings were made for this theme. Caprasimo, Caveat Brush and Literata are under the SIL Open Font License 1.1, with licence texts in `assets/fonts`.
