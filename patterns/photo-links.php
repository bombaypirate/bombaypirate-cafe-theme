<?php
/**
 * Title: Photo navigation
 * Slug: bombaypirate-cafe-theme/photo-links
 * Categories: bombaypirate-cafe-theme
 * Inserter: no
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:post-navigation-link {"type":"previous","showTitle":true,"label":"Older:"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/photos/' ) ); ?>">Back to the pinboard</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:post-navigation-link {"showTitle":true,"label":"Newer:"} /--></div>
<!-- /wp:group -->
