<?php
/**
 * Chức năng: phần đầu trang (thẻ <head>, mở <body>, tên website).
 * Được gọi bằng get_header(), ghi đè header.php của theme cha.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header>
     <h2><?php bloginfo('name'); ?></h2>

    <nav class="child-menu">
        <?php wp_nav_menu(array('theme_location' => 'menu-1', 'container' => false)); ?>
    </nav>
    <button type="button" class="btn-demo">Liên hệ</button>
</header>