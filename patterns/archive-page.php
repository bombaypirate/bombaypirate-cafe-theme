<?php
/**
 * Title: Full archive, for a page
 * Slug: bombaypirate-cafe-theme/archive-page
 * Categories: bombaypirate-cafe-theme
 * Description: Lists every post, thirty at a time, on an ordinary page.
 */
?>
<!-- wp:columns {"align":"wide","className":"archive-columns","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide archive-columns"><!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:heading -->
<h2 class="wp-block-heading">By year</h2>
<!-- /wp:heading -->

<!-- wp:archives {"type":"yearly","className":"chips"} /-->

<!-- wp:heading -->
<h2 class="wp-block-heading">By category</h2>
<!-- /wp:heading -->

<!-- wp:categories {"showOnlyTopLevel":true,"className":"chips"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"backgroundColor":"white","className":"is-style-folded-sheet","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"width":"70%"} -->
<div class="wp-block-column is-style-folded-sheet has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--50);flex-basis:70%"><!-- wp:query {"queryId":2,"query":{"perPage":30,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"is-style-ledger","style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"layout":{"type":"default"},"style":{"spacing":{"blockGap":"4px","padding":{"top":"16px","bottom":"16px"}}}} -->
<div class="wp-block-group" style="padding-top:16px;padding-bottom:16px"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"blockGap":"2px 20px"}}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date {"textColor":"rust"} /--></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"category","className":"post-meta"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"Newer"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"Older"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
