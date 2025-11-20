<?php
if (!class_exists('Adsett_Page_Title')) return;

$titles = adsett()->pagetitle->get_title();
if(!empty($titles['title']) || !empty($titles['sub_title'])){  
$align_cls = !empty($text_align) ? 'text-'.$text_align : 'text-center';
?>
<div class="pxl-pt-wrap d-flex <?php echo esc_attr($align_cls) ?>"> 
    <div class="pxl-page-title">
    	<?php if(!empty($titles['title'])): ?>
        	<h1 class="main-title"><?php pxl_print_html($titles['title']) ?></h1>
        <?php endif; ?>
        <?php if(!empty($titles['sub_title'])): ?>
            <div class="sub-title"><?php echo adsett_html($titles['sub_title']) ?></div>
        <?php endif; ?>
    </div> 
</div>
<?php } ?>