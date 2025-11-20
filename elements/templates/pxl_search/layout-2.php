<?php 
extract($settings); 
?>
<div class="pxl-search-wrap d-flex-wrap layout-<?php echo esc_attr($layout) ?>">
    <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <div class="pxl-search-inner row g-10">
            <div class="col-12 col-sm-auto">
                <input type="search" class="search-field" placeholder="<?php echo esc_attr( $settings['placeholder']); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                <button type="submit" class="search-submit-xs d-sm-none" value=""><span class="pxli-search-400"></span></button>
            </div>
            <div class="col-12 col-sm-auto d-none d-sm-block">
                <button type="submit" class="search-submit" value=""><?php echo esc_html__( 'Search Now', 'adsett' ) ?><span class="pxl-icon right flaticon flaticon-next"></span></button>
            </div>
        </div>
    </form>
</div>