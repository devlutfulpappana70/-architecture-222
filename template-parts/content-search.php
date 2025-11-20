<?php
/**
 * @package Adsett
 */
$archive_readmore = adsett()->get_theme_opt('archive_readmore', '0');
$archive_readmore_text = adsett()->get_theme_opt( 'archive_readmore_text', esc_html__('Read more', 'adsett') );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('pxl-archive-post search-results-post'); ?>>
     
    <div class="post-content">
        <h3 class="post-title">
            <a href="<?php echo esc_url( get_permalink()); ?>" title="<?php the_title_attribute(); ?>">
                <?php if(is_sticky()): ?>
                    <i class="pxli-star"></i>
                <?php endif; ?>
                <?php the_title(); ?>
            </a>
        </h3>
        <div class="post-excerpt">
            <?php
                adsett()->blog->get_excerpt();
                adsett()->page->get_link_pages();
            ?>
        </div>
        <?php if( $archive_readmore == '1'): ?>
            <div class="post-readmore">
                <a class="pxl-btn" href="<?php echo esc_url( get_permalink()); ?>">
                    <span><?php echo adsett_html($archive_readmore_text); ?></span>
                </a>
            </div>
        <?php endif; ?>
         
    </div>
</article><!-- #post -->