<?php
/*
Template Name: Страница О Нас
*/
?>
<?php get_header(); ?>
<main>
    <section class="pageAbout secFirst secLast">
        <div class="container">
            <h1 class="h2_36"><?php the_field('text_title'); ?></h1>
            <div class="pageAbout__tabs tabs">
                <div class="pageAbout__tabs-top">
                    <a data-tab-title="about" class="active" href="##"><?php the_field('about_selfiecredit'); ?></a>
                    <a data-tab-title="terms" href="##"><?php the_field('about_registration'); ?></a>
                    <a data-tab-title="docs" href="##"><?php the_field('about_documents'); ?></a>
                </div>
                <div class="pageAbout__tabs-main">
                    <div class="tab active" data-tab-body="about">
                        <div class="txt-content">
                            <?php the_field('redaktor'); ?>
                        </div>
                    </div>
                    <div class="tab pageAbout__tab-terms" data-tab-body="terms">
                        <?php the_field('redaktor_registration'); ?>
                    </div>
                    <div class="tab" data-tab-body="docs">
                        <?php if( have_rows('about_documents_repeater') ): ?>
                            <ul class="pageAbout__doc-list">
                                <?php while( have_rows('about_documents_repeater') ): the_row();
                                    $document_file = get_sub_field('about_documents_repeater_file');
                                    $document_name = get_sub_field('about_documents_repeater_file_name'); ?>
                                    <li>
                                        <a download href="<?php echo $document_file['url']; ?>"><?php echo $document_name ?></a>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
