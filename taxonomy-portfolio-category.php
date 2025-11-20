<?php
/**
 * The template for displaying Category Portfolio
 *
 * @package Adsett
 */
get_header();
$pxl_sidebar = adsett()->get_sidebar_args(['type' => 'portfolio', 'content_col'=> '12']); // type: blog, post, page, shop, product
?>
<div class="container">
    <div class="row <?php echo esc_attr($pxl_sidebar['wrap_class']) ?>" >
        <div id="pxl-content-area" class="<?php echo esc_attr($pxl_sidebar['content_class']) ?>">
            <?php if ( have_posts() ): ?>
            <main id="pxl-content-main" class="pxl-content-main content-archive pxl-post-list layout-portfolio-list-1">
                <?php  
                    $i = 0;
                    while ( have_posts() ) {
                        $item_idx_cls =  ($i + 1 )%2 === 0 ? 'item-idx-even' : 'item-idx-odd';
                        the_post();
                        echo '<div class="grid-item '.$item_idx_cls.'">';
                        get_template_part( 'template-parts/content','portfolio' );
                        echo '</div>';
                        $i++;
                    }
                ?>
            </main>
            <?php 
                adsett()->page->get_pagination();
            else:
                get_template_part( 'template-parts/content', 'none' );
            endif; ?>
        </div>
        <?php if ($pxl_sidebar['sidebar_class']) : ?>
            <div id="pxl-sidebar-area" class="<?php echo esc_attr($pxl_sidebar['sidebar_class']) ?>">
                <div class="sidebar-area-wrap">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>