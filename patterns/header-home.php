<?php
/**
 * Title: Header, front page
 * Slug: bombaypirate-cafe-theme/header-home
 * Categories: bombaypirate-cafe-theme
 * Inserter: no
 */
?>
<!-- wp:group {"className":"site-head","layout":{"type":"constrained","wideSize":"1240px"},"style":{"spacing":{"padding":{"top":"10px","bottom":"10px"}}}} -->
<div class="wp-block-group site-head" style="padding-top:10px;padding-bottom:10px"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"blockGap":"0 24px"}}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":1} /-->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"0 20px"}}} -->
<!-- wp:navigation-link {"label":"Blog","url":"<?php echo esc_url( home_url( '/#blog' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Photos","url":"<?php echo esc_url( home_url( '/photos/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"About","url":"<?php echo esc_url( home_url( '/about/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( home_url( '/get-in-touch/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
