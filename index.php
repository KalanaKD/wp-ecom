<?php
get_header();
?>

<main class="relative z-20 py-32 px-margin-mobile md:px-margin-desktop min-h-screen">
    <div class="max-w-container-max mx-auto">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <h1 class="font-h1 text-h1-mobile md:text-h1 text-on-surface mb-8"><?php the_title(); ?></h1>
            <div class="text-body-lg text-on-surface-variant leading-relaxed"><?php the_content(); ?></div>
        <?php endwhile; else : ?>
            <p class="text-body-lg text-on-surface-variant">No content found.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
