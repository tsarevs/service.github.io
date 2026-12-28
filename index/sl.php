<main>
  <div class="container">
    <?php get_template_part('include/search'); ?>
    <div class="row title">
      <p><?php echo __( 'Добро пожаловать на сервисный сайт AVON!<br>Здесь Вы найдёте всё необходимое для успешного сотрудничества в роли Координатора', 'avon' ); ?></p>
    </div>
    <div class="row section">
      <section>
        <a href="<?php echo get_category_link(1); ?>">
          <h2><?php echo get_cat_name(1); ?></h2>
          <p><?php echo __( 'программа Лидерства AVON', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>

      <section>
        <a href="<?php echo get_category_link(2); ?>" style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/lichnaya-gruppa.jpg');">
          <h2><?php echo get_cat_name(2); ?></h2>
          <p><?php echo __( 'это ключ к достижению успеха', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(3); ?>">
          <h2><?php echo get_cat_name(3); ?></h2>
          <p><?php echo __( 'полезные материалы', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(4); ?>" style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/video-instrukcii.jpg');">
          <h2><?php echo get_cat_name(4); ?></h2>
          <p><?php echo __( 'материалы в видеоформате', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="<?php echo get_category_link(5); ?>">
          <h2><?php echo get_cat_name(5); ?></h2>
          <p><?php echo __( 'инструменты для успешного сотрудничества', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>
      <section>
        <a href="/" style="background-image: url('<?php echo get_template_directory_uri(); ?>/img/zakaz-i-skidka.jpg');">
          <h2>Для Представителей</h2>
          <p><?php echo __( 'перейти на сайт для Представителей', 'avon' ); ?></p>
          <span class="ani"><?php echo __( 'ПОДРОБНЕЕ', 'avon' ); ?></span>
        </a>
      </section>

    </div>
  </div>
</main>
