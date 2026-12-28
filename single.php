<?php get_header(); ?>

<main>
  <div class="container">
    <article>
      <?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
      <div class="title">
        <h1><?php the_title(); ?></h1>
      </div>
      <div class="content">
        <?php the_content(); ?>
      </div>
      <?php endwhile; ?>
    </article>
    <aside>
      <?php get_sidebar(); ?>
    </aside>
  </div>
</main>

<?php get_footer(); ?>
