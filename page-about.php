<?php get_header(); ?>

<main class="about-page">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <div class="about-photo">
      <?php the_post_thumbnail( 'medium' ); ?>
    </div>
    <div class="about-bio">
      <?php the_content(); ?>
    </div>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
