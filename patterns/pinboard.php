<?php
/**
 * Title: Photo pinboard
 * Slug: bombaypirate-cafe-theme/pinboard
 * Categories: bombaypirate-cafe-theme
 * Description: Every entry in the Photos post type, pinned to the board.
 */
?>
<!-- wp:query {"align":"wide","queryId":3,"query":{"perPage":24,"pages":0,"offset":0,"postType":"photos","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"pins"} -->
<!-- wp:group {"className":"pin","backgroundColor":"white","textColor":"ink","layout":{"type":"default"},"style":{"spacing":{"blockGap":"8px","padding":{"top":"12px","bottom":"14px","left":"12px","right":"12px"}}}} -->
<div class="wp-block-group pin has-ink-color has-white-background-color has-text-color has-background" style="padding-top:12px;padding-right:12px;padding-bottom:14px;padding-left:12px"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","sizeSlug":"large"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"textAlign":"center","fontSize":"large","fontFamily":"caveat-brush"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"Newer"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"Older"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>No photos pinned up yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
