<?php
/**
 * Search Form
 */

?>
<form role="search" method="get" class="pxl-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" class="pxl-search-field" placeholder="<?php esc_attr_e('Search...', 'adsett'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	<button type="submit" class="pxl-search-submit" value=""><span class="pxli-search-400"></span></button>
</form>