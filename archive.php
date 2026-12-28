<?php get_header(); ?>

<main>
  <div class="container">
    <?php get_template_part('include/search'); ?>
    <div class="row title">
      <h1><?php single_cat_title(); ?></h1>
      <p><?php echo category_description(); ?></p>
    </div>
    <div class="row section">

      <?php if (have_posts()) :
   	  $post = $posts[0];
  		while (have_posts()) : the_post(); ?>
      <section>
        <a href="<?php the_permalink() ?>">
          <h2><?php the_title(); ?></h2>
          <p><?php the_content_limit(60, "..."); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
  		<?php endwhile;
  		endif; ?>

    </div>
  </div>
</main>

<?php get_footer(); ?>
