<?php get_header(); ?>

<main>
  <div class="container">
    <?php get_template_part('include/search'); ?>
    <div class="row title">
      <h1><?php echo __( 'Ошибка 404!', 'avon' ); ?></h1>
      <p><?php echo __( 'Извините, но такой страницы нету.', 'avon' ); ?></p>
    </div>
  </div>
</main>

<?php get_footer(); ?>
