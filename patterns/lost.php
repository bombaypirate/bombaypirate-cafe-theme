<?php
/**
 * Title: 404: broken espresso machine
 * Slug: bombaypirate-cafe-theme/lost
 * Categories: bombaypirate-cafe-theme
 * Inserter: no
 */
?>
<!-- wp:group {"className":"lost-scene site-page","backgroundColor":"teal","layout":{"type":"default"}} -->
<div class="wp-block-group lost-scene site-page has-teal-background-color has-background"><!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"1160px","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">404: not on the menu</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>That page doesn’t exist, and the espresso machine has given up too. The hand grinder still works: click it to pick a category.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the café</a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"ink","textColor":"cream"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-cream-color has-ink-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/archive/' ) ); ?>">Full archive</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cafe-stage lost-stage","layout":{"type":"default"}} -->
<div class="wp-block-group cafe-stage lost-stage"><!-- wp:pattern {"slug":"bombaypirate-cafe-theme/grinder"} /-->

<!-- wp:bombaypirate-cafe-theme/art {"art":"espresso"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
