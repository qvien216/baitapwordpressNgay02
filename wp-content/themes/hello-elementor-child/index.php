<?php
/**
 * Chức năng: template mặc định, hiển thị nội dung bằng vòng lặp WordPress
 * khi không có template nào cụ thể hơn.
 */
get_header();
?>

<main>
    <h1>Welcome to My Website</h1>

    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
    ?>

        <h2><?php the_title(); ?></h2>
        <?php the_content(); ?>

    <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>