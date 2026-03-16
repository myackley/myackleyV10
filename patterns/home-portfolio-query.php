<?php
/**
 * Title: Home, Portfolio Query
 * Slug: myackleyV10/home-portfolio-query
 * Categories: Query
 */
?>
<!-- wp:group {"color":{"background":"#e8ebf1"}},"layout":{"type":"constrained"}} -->
<div id="work" class="wp-block-group has-background" style="background-color:#e8ebf1;"><!-- wp:group {"layout":{"type":"constrained","contentSize":"80vw"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Work</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":33,"query":{"perPage":4,"pages":0,"offset":0,"postType":"portfolio","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"parents":[],"format":[]},"metadata":{"categories":["posts"],"patternName":"core/query-medium-posts","name":"Image at left"},"className":"portfolio-query","layout":{"type":"constrained","contentSize":""}} -->
<div class="wp-block-query portfolio-query"><!-- wp:post-template -->
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:post-featured-image {"width":"","sizeSlug":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:post-title /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->