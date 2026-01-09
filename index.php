<?php get_header(); ?>

<main>
    <h1>Blog</h1>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>

            <article>
                <h2>
  <a href="<?php the_permalink(); ?>">
    <?php the_title(); ?>
  </a>
</h2>

             
   


                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <p><?php the_excerpt(); ?></p>
            </article>

        <?php endwhile; ?>
    <?php else : ?>
        <p>No posts found.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
