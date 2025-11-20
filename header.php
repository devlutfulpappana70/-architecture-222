<?php
/**
 * @package Adsett
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="profile" href="//gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php $pxl_page_cls = apply_filters( 'pxl_page_class', 'pxl-page' ); ?>
    <div id="pxl-page" class="<?php echo esc_attr($pxl_page_cls) ?>">
        <div class="pxl-page-overlay"></div>
        <?php adsett()->page->get_site_loader(); ?>
        <?php adsett()->header->getHeader(); ?>
        <?php adsett()->pagetitle->get_page_title(); ?>
        <div id="pxl-main" class="pxl-main">
            