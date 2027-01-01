# BombayPirate Cafe Theme: design

A folded-paper theme for bombaypirate.com. The blog is a small café: you don't read a menu bar, you poke at the counter.

This file is the reference for anyone, human or AI, changing the theme. `theme.json` is the source of truth for values. If the two disagree, fix this file.

## Idea

- **Paper, not pixels.** Everything looks cut and folded. Flat colour, a light side and a shaded side, one turned corner. No gradients for shine, no rounded corners, no blurred shadows.
- **One light source**, top left. Shadows fall down and to the right as flat shapes.
- **Each page owns one colour**, edge to edge.
- **Quirky in the pictures, plain in the words.** The drawings carry the jokes. Body text stays calm and easy to read.

## Typography

| Use | Size | Preset | Typeface |
| --- | --- | --- | --- |
| Small text: dates and categories in lists, captions, footer | 14px | `small` | Literata |
| Paragraphs, links, buttons, form fields, the date and category on a post | 16px | `medium` | Literata |
| H3, post titles in lists, site title, quotes | 24px | `large` | Caprasimo |
| H2 | 32px | `x-large` | Caprasimo |
| H1, page and post titles | 40px | `xx-large` | Caprasimo |

- These are the only five sizes. Fluid type and custom sizes are off in `theme.json`, so they stay exact on every screen.
- H4 and H5 are 16px, H6 is 14px. Avoid going below H3 in posts.
- Body line height is 1.6. Headings are 1.15. Text columns are 720px wide at most.
- **Caveat Brush** is handwriting: the counter ticket, slip titles and the pirate's speech bubble. Never use it for body text.
- Lettering inside the drawings ("Menu", "Grind me") is part of the picture and scales with it, so it isn't on this scale.
- All fonts are bundled in `assets/fonts`. Nothing loads from Google.

## Colour

| Name | Hex | Slug | Use |
| --- | --- | --- | --- |
| Ink | `#241A14` | `ink` | Text, footer |
| Brown | `#4B2F20` | `brown` | Form field underline |
| Cork | `#7A4E32` | `cork` | Photo board, photo pages |
| Kraft | `#D9BF94` | `kraft` | Archive pages, dotted rules |
| Cream | `#F6EDDC` | `cream` | Posts and pages |
| Paper white | `#FFFBF2` | `white` | Sheets laid on a colour |
| Sunflower | `#F0B02E` | `sun` | Front page, Contact |
| Rust | `#A8401C` | `rust` | About, buttons, links in lists |
| Rose | `#E59C84` | `rose` | Category and year pages |
| Plum | `#6B2E3E` | `plum` | Behind Today's menu, button hover |
| Enamel | `#77A19B` | `teal` | 404 only |

Use ink text on cream, white, kraft, sunflower, rose and enamel. Use paper white or cream text on rust, plum, cork and ink. Don't put rust text on sunflower, rose or enamel: it's too hard to read.

## Spacing and layout

- Six steps: 8px, 16px, 24px, then three that grow with the screen (28 to 44, 40 to 72, 56 to 104).
- Text column 720px. Wide column 1160px. Page gutter is 5vw, never under 18px.
- Main breakpoints: 781px for columns (WordPress's own) and 820px for the café scene.

## Templates

| In the Site Editor | File | Colour | Used for |
| --- | --- | --- | --- |
| Front Page | `front-page.html` | Sunflower, plum | The café and the ten latest posts |
| Index | `index.html` | Kraft | Fallback for anything without its own template |
| Full Archive | `page-archive.html` | Kraft | A page with the slug `archive`, or any page you pick it for |
| Blog Home | `home.html` | Kraft | The same list, if a Posts page is set in Settings › Reading |
| Pages (Single Page) | `page.html` | Cream | Ordinary pages |
| Single Page, No Title | `page-no-title.html` | Cream | Pages that bring their own heading |
| Single Posts | `single.html` | Cream | Blog posts. The featured image isn't shown, so put pictures in the post itself |
| About | `page-about.html` | Rust, sunflower | A page with the slug `about`, or any page you pick it for |
| Contact | `page-contact.html` | Sunflower | Any page you pick it for. The form is the page's own content |
| Photos pinboard | `page-photos.html` | Cork | The page with the slug `photos`. Lists every entry in the Photos post type |
| Single Photo | `single-photos.html` | Cork | One photo, uncropped, with its words underneath |
| Page: 404 | `404.html` | Enamel | Missing pages |
| All Archives | `archive.html` | Rose | Categories, tags and years |
| Search Results | `search.html` | Kraft | Search |

Parts: `header`, `header-home` (same, but the site title is the H1) and `footer`, which also carries the pirate.

## Components

### Cafe art block

`bombaypirate-cafe-theme/art` prints one drawing from `assets/art`. In the sidebar you can change the drawing, its lettering (one line each), its link and its screen-reader description.

Drawings: `grinder`, `menu`, `mugs`, `moka`, `board`, `boat`, `espresso`, `pirate`.

To add one: save an SVG in `assets/art` with `{{1}}`, `{{2}}` where lettering goes, then add it to the lists in `blocks/art/render.php` and `blocks/art/index.js`.

### Café items

An object that opens floating links is an ordinary Group:

```
Group .cafe-item .cafe-item--grinder
├── Cafe art (grinder)
└── Group .cafe-slips
    ├── Paragraph .cafe-slips__title
    └── Buttons, or Social Icons with .paper-links
```

`assets/js/cafe.js` finds every `.cafe-item` and wires it up. The links are core blocks, so add, remove or reorder them in the editor. Keep the class names.

### Paper

- **Folded sheet**: a Group style. White paper with a turned corner.
- **Ledger**: a Group and Post Template style. Dotted rules between items.
- **Buttons**: one folded corner, top right.
- **Chips**: category and year lists, class `chips`.
- **Paper links**: Social Icons with labels on, class `paper-links`.

### Pinboard

The board lists the `photos` post type, which the site registers itself (the theme doesn't). Each pin is the photo's featured image, cropped square, with its title in Caveat Brush. Clicking opens the photo uncropped. That page shows the entry's own content, which already holds the picture, so it doesn't print the featured image again. Every photo needs both: a featured image for the board and the picture in its content. It shows 24 a page; change that in the Query Loop's settings.

The post type has no archive, so `/photos/` is an ordinary page. Anything typed into that page's own content doesn't show, because the template lists the photos itself.

### The pirate

He sails left to right along the bottom of every page as you scroll. At 50% the flag goes up and he says "Arr, we are half way there". The bubble goes at 75% and the flag stays. He never blocks a click and screen readers skip him.

## Motion

- Motion answers the visitor: a click, a hover or a scroll. Only small idle movements run by themselves (steam, rocking boat, the broken spring).
- Links open only after a click. Nothing opens by itself.
- Everything stops when a visitor has asked for reduced motion. The links still open and the crank still turns once.
- Without JavaScript, slips open on hover or keyboard focus.

## Accessibility

- Every clickable drawing is a real button or link with a spoken description.
- Escape closes the slips and returns focus to the object.
- Touch targets are at least 44px. Focus outlines are 3px and always visible.

## Voice

Short, warm and plain, in UK spelling. Café words are for labels ("Pick a flavour"). Instructions and errors say exactly what to do.
