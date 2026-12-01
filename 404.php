<?php
/*
Template Name: Страница 404
*/
?>
<?php get_header(); ?>
<main>
    <section class="error404">
        <div class="container">
            <?php
            $image = get_field('page_404_image');
            if( !empty( $image ) ): ?>
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
            <?php endif; ?>
            <div class="error404__text">
                <p><?php the_field('page_404_description'); ?></p>
                <h1><?php the_field('page_404_title'); ?></h1>
                <a href="<?php echo home_url(); ?>" class="orangeGradient-btn"><?php the_field('page_404_button'); ?></a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
