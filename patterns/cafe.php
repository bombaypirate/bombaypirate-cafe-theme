<?php
/**
 * Title: BombayPirate Cafe counter
 * Slug: bombaypirate-cafe-theme/cafe
 * Categories: bombaypirate-cafe-theme
 * Description: The interactive barista station.
 */
?>
<!-- wp:group {"tagName":"section","className":"cafe-scene","backgroundColor":"sun","layout":{"type":"default"}} -->
<section class="wp-block-group cafe-scene has-sun-background-color has-background"><!-- wp:template-part {"slug":"header-home","tagName":"header"} /-->

<!-- wp:group {"className":"cafe-stage","layout":{"type":"default"}} -->
<div class="wp-block-group cafe-stage"><!-- wp:bombaypirate-cafe-theme/art {"art":"boat"} /-->

<!-- wp:paragraph {"className":"cafe-tagline"} -->
<p class="cafe-tagline">Open source, WordPress, books, films and cities. Pull up a chair.</p>
<!-- /wp:paragraph -->

<!-- wp:bombaypirate-cafe-theme/art {"art":"board","url":"<?php echo esc_url( home_url( '/photos/' ) ); ?>"} /-->

<!-- wp:pattern {"slug":"bombaypirate-cafe-theme/grinder"} /-->

<!-- wp:bombaypirate-cafe-theme/art {"art":"menu","url":"<?php echo esc_url( home_url( '/#blog' ) ); ?>"} /-->

<!-- wp:group {"className":"cafe-item cafe-item--mugs","layout":{"type":"default"}} -->
<div class="wp-block-group cafe-item cafe-item--mugs"><!-- wp:bombaypirate-cafe-theme/art {"art":"mugs"} /-->

<!-- wp:group {"className":"cafe-slips","layout":{"type":"default"}} -->
<div class="wp-block-group cafe-slips"><!-- wp:paragraph {"className":"cafe-slips__title","fontFamily":"caveat-brush","fontSize":"large"} -->
<p class="cafe-slips__title has-caveat-brush-font-family has-large-font-size">Say Hello</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"openInNewTab":true,"showLabels":true,"className":"paper-links"} -->
<ul class="wp-block-social-links has-visible-labels paper-links"><!-- wp:social-link {"url":"https://w.org/@adityakane","service":"wordpress","label":"WordPress Profile"} /-->

<!-- wp:social-link {"url":"https://adityakane.com","service":"mail","label":"Newsletter"} /-->

<!-- wp:social-link {"url":"https://github.com/bombaypirate","service":"github","label":"GitHub"} /-->

<!-- wp:social-link {"url":"https://www.linkedin.com/in/adityakane/","service":"linkedin","label":"LinkedIn"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cafe-item cafe-item--moka","layout":{"type":"default"}} -->
<div class="wp-block-group cafe-item cafe-item--moka"><!-- wp:bombaypirate-cafe-theme/art {"art":"moka"} /-->

<!-- wp:group {"className":"cafe-slips","layout":{"type":"default"}} -->
<div class="wp-block-group cafe-slips"><!-- wp:paragraph {"className":"cafe-slips__title","fontFamily":"caveat-brush","fontSize":"large"} -->
<p class="cafe-slips__title has-caveat-brush-font-family has-large-font-size">Fresh from the pot</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"sun","textColor":"ink"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ink-color has-sun-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"cream","textColor":"ink"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ink-color has-cream-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/get-in-touch/' ) ); ?>">Contact</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"cafe-ticket","fontFamily":"caveat-brush","fontSize":"large"} -->
<p class="cafe-ticket has-caveat-brush-font-family has-large-font-size">Tap anything on the counter</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
