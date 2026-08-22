<?php get_header(); ?>

<main>
  <div class="entries">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <div class="entry">
          <p class="entry-date"><?php echo get_the_date( 'm.d.Y' ); ?></p>
          <div class="entry-title"><?php the_title(); ?></div>
        </div>
      <?php endwhile; ?>
    <?php else : ?>
      <div class="entry">
        <p class="entry-date">&nbsp;</p>
        <div class="entry-title">Nothing posted yet.</div>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
