<!-- <?php
get_template_part('partials/page-layout-hero', null, array(
    'bg_image'      => get_field('all_products_hero_image'),
    'span_text'     => get_field('all_products_hero_span'),
    'title_text'    => get_field('all_products_hero_hero_title'),
));
?> -->

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

<div class="container all-products-breadcrumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex align-items-center">
            <li class="breadcrumb-item">
                <a href="<?php echo esc_url(home_url()); ?>">Home</a>
            </li>
            <li class="breadcrumb-item active small-text all-products-active-link" aria-current="page">
                <?php the_title(); ?>
            </li>
        </ol>
    </nav>
</div>

<div class="container mt-sm-5 pb-4 mt-lg-4">

    <!-- Editable WordPress Page Content -->
    <?php if ( trim( get_the_content() ) ) : ?>
    <div class="all-products-page-content">
        <?php the_content(); ?>
    </div>
    <?php endif; ?>

    <!-- Existing Section Header -->
    <?php
    get_template_part('partials/section-header-simplified', null, array(
        'h5_text' => get_field('all_products_header'),
    ));
    ?>

    <!-- Existing Products Grid -->
    <?php get_template_part('partials/products-grid'); ?>

</div>

<?php endwhile; endif; ?>