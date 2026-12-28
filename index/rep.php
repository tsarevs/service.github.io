<main>
  <div class="container">
    <?php get_template_part('include/search'); ?>
    <div class="row title">
      <p><?php echo __( 'Добро пожаловать на сервисный сайт AVON!<br>Здесь Вы найдёте всё необходимое для успешного сотрудничества в роли Представителя', 'avon' ); ?></p>
    </div>
    <div class="row section">
      <section>
        <a href="<?php echo get_category_link(1); ?>">
          <h2><?php echo get_cat_name(1); ?></h2>
          <p><?php echo __( 'полезные материалы', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>

      <section>
        <a href="<?php echo get_category_link(10); ?>" style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/zakaz-i-skidka.jpg');">
          <h2><?php echo get_cat_name(10); ?></h2>
          <p><?php echo __( 'удобство и выгода', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(11); ?>">
          <h2><?php echo get_cat_name(11); ?></h2>
          <p><?php echo __( 'варианты и сроки', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(13); ?>" style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/vozvrat-i-obmen.jpg');">
          <h2><?php echo get_cat_name(13); ?></h2>
          <p><?php echo __( 'правила оформления', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(14); ?>">
          <h2><?php echo get_cat_name(14); ?></h2>
          <p><?php echo __( 'способы и условия', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(16); ?>" style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/kontakty.jpg');">
          <h2><?php echo get_cat_name(16); ?></h2>
          <p><?php echo __( 'как получить информацию', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>

    </div>
  </div>
</main>
