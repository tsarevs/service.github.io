<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<!-- META -->
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <?php wp_head(); ?>
<!-- FOR IE -->
<!--[if lt IE 9]>
    <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->
<!--[if lt IE 9]>
    <script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
<![endif]-->
</head>

<body <?php body_class(); ?>>
<?php get_template_part('include/analytics'); ?>
  <header>
    <div class="container">
      <div class="row">
        <div class="logo">
          <a href="<?php bloginfo('url'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/img/logo.png"></a>
        </div>

        <nav>
          <?php
          wp_nav_menu( array(
            'container' =>false,
            'echo' => true,
            'before' => '',
            'after' => '',
            'link_before' => '',
            'link_after' => '',
            'depth' => 0)
          );
          ?>
        </nav>

        <div class="mobMenu">
          <label role="button" aria-label="Меню" class="HeaderMobileBurger">
            <span></span>
            <span></span>
            <span></span>
          </label>
          <span class="text"><?php echo __( 'МЕНЮ', 'avon' ); ?></span>
        </div>

        <div class="search">
          <form method="get" action="<?php echo home_url( '/' ) ?>" class="search-form">
            <input type="text" name="s" class="search-input" value="<?php if(is_search()){the_search_query();}else{echo __( 'Поиск', 'avon' );} ?>" onfocus="if(this.value == '<?php if(is_search()){the_search_query();}else{echo __( 'Поиск', 'avon' );} ?>') { this.value = ''; }" onblur="if(this.value == '') { this.value = '<?php if(is_search()){the_search_query();}else{echo __( 'Поиск', 'avon' );} ?>'; }">
            <button type="submit" class="search-btn fa"></button>
          </form>
        </div>
      </div>
    </div>
  </header>
