<?php 
extract($settings); 
?>
 
<div class="pxl-search-wrap search-normal layout-<?php echo esc_attr($layout) ?>">
    <form role="search" method="get" class="pxl-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <input type="search" class="pxl-search-field" placeholder="<?php echo esc_attr( $settings['placeholder']); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off"/>
        <button type="submit" class="pxl-search-submit" value=""><span class="pxli-search-400"></span></button>
    </form>
</div>
 
 

 