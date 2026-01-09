<?php get_header(); ?>

<main>
    <h1>Blog</h1>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>

            <article style="margin-bottom:40px;">
                <h2><?php the_title(); ?></h2>

                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail('large');
                } else {
                    echo '<p>No featured image</p>';
                }
                ?>

                <?php the_content(); ?>
            </article>

        <?php endwhile; ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
