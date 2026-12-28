<?php get_header(); ?>

<main>
  <div class="container">
    <?php get_template_part('include/search'); ?>
    <div class="row title">
      <h1><?php echo __( 'Результаты поиска по запросу', 'avon' ); ?> <b><?php the_search_query(); ?></b></h1>
    </div>
    <div class="row section">

      <?php if (have_posts()){
        global $post;
   	  $post = $posts[0];
  		while (have_posts()) : the_post(); $post_ID = $post->ID; $cat = get_the_category($post_ID); $cat_ID = $cat[0]->cat_ID ;?>
      <section>
        <a href="<?php the_permalink() ?>">
          <h2><?php the_title(); ?></h2>
          <h5><?php echo get_cat_name($cat_ID); ?></h5>
          <p><?php the_content_limit(60, "..."); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
  		<?php endwhile;
    }else{
    ?>
      <div class="search-no-result">
        <img src="<?php echo get_template_directory_uri(); ?>/img/no_result.gif"></a>
        <h2><?php echo __( 'К сожалению, по вашему запросу ни чего не найдено', 'avon' ); ?></h2>
      </div>
    <?php
    } ?>

    </div>
  </div>
</main>

<?php get_footer(); ?>
