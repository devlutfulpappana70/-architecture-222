<?php
/**
 * @package Adsett
 */
?>
 
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="pxl-entry-content clearfix">
        <?php the_content(); ?>
    </div> 
    <?php adsett()->page->get_page_static_template(); ?>
    <?php adsett()->page->get_link_pages(); ?>
</article> 
