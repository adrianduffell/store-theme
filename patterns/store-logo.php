<?php
/**
 * Title: Store logo
 * Slug: store-theme/store-logo
 * Inserter: false
 *
 * @package store-theme
 */
?>
<!-- wp:image {"width":"120px","height":"auto","sizeSlug":"full","linkDestination":"custom","className":"store-header__logo","style":{"spacing":{"margin":{"top":"0","right":"0","bottom":"0","left":"0"}}}} -->
<figure class="wp-block-image size-full is-resized store-header__logo" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( get_theme_file_uri( 'images/store.png' ) ); ?>" alt="Store" style="width:120px;height:auto" /></a></figure>
<!-- /wp:image -->
