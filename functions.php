<?php
 // define( 'WP_DEBUG', true );
 // ini_set('display_errors', '1');
 // ini_set('error_reporting', E_ALL);

 //Правим head
 remove_action('wp_head','wp_generator');
 remove_action('wp_head','wlwmanifest_link');
 remove_action('wp_head','rsd_link');
 remove_action('wp_head','start_post_rel_link',10,0);
 remove_action('wp_head','index_rel_link');
 remove_action('wp_head','rel_canonical');
 remove_action('wp_head','adjacent_posts_rel_link_wp_head', 10, 0 );
 remove_action('wp_head','wp_shortlink_wp_head', 10, 0 );
 remove_filter('the_content', 'wptexturize');

 remove_action('wp_head', 'wp_print_scripts');
 remove_action('wp_head', 'wp_print_head_scripts', 9);
 remove_action('wp_head', 'wp_enqueue_scripts', 1);
 add_action('wp_footer', 'wp_print_scripts', 5);
 add_action('wp_footer', 'wp_enqueue_scripts', 5);
 add_action('wp_footer', 'wp_print_head_scripts', 5);

 // Загрузка функций темы
 //require_once (TEMPLATEPATH . '/types/avon.php');

 function remove_block_css(){
   wp_dequeue_style( 'wp-block-library' );
 }
 add_action( 'wp_enqueue_scripts', 'remove_block_css', 100 );

 /*
   Отключаем редакции
 */
 function avon_revisions_to_keep( $revisions ) {
     return 0;
 }
 add_filter( 'wp_revisions_to_keep', 'avon_revisions_to_keep' );

//Грузим CSS и JS
function avon_scripts_method() {
	wp_enqueue_style( 'fonts', get_stylesheet_directory_uri() . '/css/fonts.css', ''. true );
	wp_enqueue_style( 'normalize', get_stylesheet_directory_uri() . '/css/normalize.css', ''. true );
  wp_enqueue_style( 'header', get_stylesheet_directory_uri() . '/css/header.css', ''. true );
  wp_enqueue_style( 'footer', get_stylesheet_directory_uri() . '/css/footer.css', ''. true );
  wp_enqueue_style( 'service', get_stylesheet_directory_uri() . '/style.css', ''. true );
  if(is_home()||is_archive()||is_search()){
    wp_enqueue_style( 'home', get_stylesheet_directory_uri() . '/css/home.css', ''. true );
  }
  // if(get_post_type()=='post'&&is_archive()){
  //   wp_enqueue_style( 'archive_post', get_stylesheet_directory_uri() . '/css/archive_post.css', ''. true );
  // }
  // if(get_post_type()=='avon'&&is_archive()){
  //   wp_enqueue_style( 'archive_avon', get_stylesheet_directory_uri() . '/css/archive_avon.css', ''. true );
  // }
  // if(get_post_type()=='reviews'&&is_archive()){
  //   wp_enqueue_style( 'archive_reviews', get_stylesheet_directory_uri() . '/css/archive_reviews.css', ''. true );
  // }
  // if(get_post_type()=='post'&&is_single()){
  //   wp_enqueue_style( 'single_post', get_stylesheet_directory_uri() . '/css/single_post.css', ''. true );
  //   wp_enqueue_style( 'content', get_stylesheet_directory_uri() . '/css/content-style.css', ''. true );
  // }
  // if(get_post_type()=='attachment'&&is_single()){
  //   wp_enqueue_style( 'attachment', get_stylesheet_directory_uri() . '/css/attachment.css', ''. true );
  //   wp_enqueue_style( 'content', get_stylesheet_directory_uri() . '/css/content-style.css', ''. true );
  // }
  // if(get_post_type()=='avon'&&is_single()&&!is_page_template()){
  //   wp_enqueue_style( 'single_avon', get_stylesheet_directory_uri() . '/css/single_avon.css', ''. true );
  //   wp_enqueue_style( 'content', get_stylesheet_directory_uri() . '/css/content-style.css', ''. true );
  // }
  // if(get_post_type()=='reviews'&&is_single()){
  //   wp_enqueue_style( 'single_reviews', get_stylesheet_directory_uri() . '/css/single_reviews.css', ''. true );
  // }
  if(is_search()){
    wp_enqueue_style( 'search', get_stylesheet_directory_uri() . '/css/search.css', ''. true );
  }
  if(is_single()){
    wp_enqueue_style( 'page', get_stylesheet_directory_uri() . '/css/single.css', ''. true );
    wp_enqueue_style( 'content', get_stylesheet_directory_uri() . '/css/content-style.css', ''. true );
  }
  if(is_page()){
    wp_enqueue_style( 'page', get_stylesheet_directory_uri() . '/css/page.css', ''. true );
    wp_enqueue_style( 'content', get_stylesheet_directory_uri() . '/css/content-style.css', ''. true );
  }
  // if(is_page('contacts')){
  //   wp_enqueue_style( 'contacts', get_stylesheet_directory_uri() . '/css/contacts.css', ''. true );
  // }
  // if(is_page('career')){
  //   wp_enqueue_style( 'career', get_stylesheet_directory_uri() . '/css/career.css', ''. true );
  // }
  // if(is_page_template('template-technology.php')||is_page_template('template-technology-main.php')||is_page_template('template-solutions.php')||is_page_template('template-solutions-main.php')||is_page_template('template-other.php')){
  //   wp_enqueue_style( 'technology', get_stylesheet_directory_uri() . '/css/technology.css', ''. true );
  // }
  // if(is_page_template('template-about.php')){
  //   wp_enqueue_style( 'aboutus', get_stylesheet_directory_uri() . '/css/about.css', ''. true );
  // }
  if(is_404()){
    wp_enqueue_style( '404', get_stylesheet_directory_uri() . '/css/404.css', ''. true );
  }
	// wp_enqueue_style( 'footer', get_stylesheet_directory_uri() . '/css/footer.css', ''. true );
  //
  // if(get_post_type()=='avon'&&is_page_template('template-woocommerce_telegram_notifications.php')){
  //   wp_enqueue_style( 'woocommerce_telegram_notifications', get_stylesheet_directory_uri() . '/css/woocommerce_telegram_notifications/style.css', ''. true );
  // }

  wp_enqueue_style( 'responsive', get_stylesheet_directory_uri() . '/css/responsive.css', ''. true );

  wp_deregister_script('jquery');
  wp_deregister_script('jquery-migrate');

	wp_enqueue_script(
		'jquery',
		get_template_directory_uri() . '/js/jquery.min.js',
		array(), ''. true
	);
  // wp_enqueue_script(
	// 	'affix',
	// 	get_template_directory_uri() . '/js/affix.js',
	// 	array('jquery'), ''. true
	// );
	// wp_enqueue_script(
	// 	'header',
	// 	get_template_directory_uri() . '/js/header.js',
	// 	array('affix'), ''. true
	// );
	wp_enqueue_script(
		'init',
		get_template_directory_uri() . '/js/init.js',
		array('jquery'), ''. true
	);

  // if(get_post_type()=='post'&&is_single()){
  //   wp_enqueue_script(
  // 		'single_post',
  // 		get_template_directory_uri() . '/js/single_post.js',
  // 		array('jquery'), ''. true
  // 	);
  // }
  // if(is_404()){
  //   wp_enqueue_script(
  // 		'404',
  // 		get_template_directory_uri() . '/js/404.js',
  // 		array('jquery'), ''. true
  // 	);
  // }
  // if(get_post_type()=='avon'&&is_single()){
  //   wp_enqueue_script(
  // 		'avon',
  // 		get_template_directory_uri() . '/js/avon.js',
  // 		array('jquery'), ''. true
  // 	);
  // }
  // if(is_home()){
  //   wp_enqueue_script(
  // 		'owl_carousel',
  // 		get_template_directory_uri() . '/js/owl.carousel.js',
  // 		array('jquery'), ''. true
  // 	);
  //   wp_enqueue_script(
  // 		'home',
  // 		get_template_directory_uri() . '/js/home.js',
  // 		array('jquery'), ''. true
  // 	);
  // }

}
add_action('wp_enqueue_scripts', 'avon_scripts_method');

//load theme editor style
function avon_add_editor_styles() {
	add_editor_style( 'css/content-style.css' );
  add_editor_style( 'css/fonts.css' );
}
add_action( 'current_screen', 'avon_add_editor_styles' );

if ( function_exists('add_theme_support') ) {
    add_theme_support('post-thumbnails');
}
//Добавляем поддержку thumb
////add_image_size('cat_cat', 600, 9999);
//add_image_size('team_thumb', 230, 9999);
// add_image_size('blog_big', 900, 9999);
// add_image_size('blog', 350, 350, true);
// add_image_size('blog_main', 300, 9999);
// add_image_size('relate_thumb', 110, 110, true);
// add_image_size('avon_thumb', 502, 9999);
// add_image_size('avon_thumb_mobile', 242, 9999);
// add_image_size('review-main_thumb', 80, 80, true);
// add_image_size('review_thumb', 150, 150, true);
//add_image_size('arch_pic', 200, 80, true);

//Добавляем форматы постов
add_theme_support( 'post-formats', array( 'aside','gallery','video' ) );
add_theme_support( 'automatic-feed-links' );
add_theme_support( "title-tag" );
$argsbg = array(
	'default-color' => 'ffffff'
);
add_theme_support( 'custom-background', $argsbg );

//Постраничная навигация
function avon_pagination($pages = '', $range = 2) {
  $showitems = ($range * 2)+1;

  global $paged;
  if(empty($paged)) $paged = 1;

  if($pages == '') {
    global $wp_query;
    $pages = $wp_query->max_num_pages;
    if(!$pages) {
       $pages = 1;
    }
  }

  if(1 != $pages) {
    echo "<div id='paginate'>";
    echo "<ol class='wp-paginate'>";
    if($paged > 2 && $paged > $range+1 && $showitems < $pages) echo "<li><a href='".get_pagenum_link(1)."' class='prev'>&laquo;</a></li>";
    if($paged > 1 && $showitems < $pages) echo "<li><a href='".get_pagenum_link($paged - 1)."' class='prev'>&lsaquo;</a></li>";

    for ($i=1; $i <= $pages; $i++) {
      if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $showitems )) {
        echo ($paged == $i)? "<li><span class='page current'>".$i."</span></li>":"<li><a href='".get_pagenum_link($i)."' class='page' >".$i."</a></li>";
      }
    }

    if ($paged < $pages && $showitems < $pages) echo "<li><a href='".get_pagenum_link($paged + 1)."' class='next'>&rsaquo;</a></li>";
    if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<li><a href='".get_pagenum_link($pages)."' class='next'>&raquo;</a></li>";
    echo "</ol>\n";
    echo "</div>\n";
  }
}

//content limit
function avon_content_limit($max_char, $more_link_text = '(more...)', $stripteaser = 0, $more_file = '') {
    $content = get_the_content($more_link_text, $stripteaser, $more_file);
    $content = apply_filters('the_content', $content);

	$content = preg_replace("/<style\\b[^>]*>(.*?)<\\/style>/s", "", $content);

    $content = str_replace(']]>', ']]&gt;', $content);
    $content = strip_tags($content);

   $getp = isset($_GET['p']) ? $_GET['p'] : null ;
   if (strlen($getp) > 0) {
      echo "";
      echo $content;
      echo "";
   }
   else if ((strlen($content)>$max_char) && ($espacio = strpos($content, " ", $max_char ))) {
        $content = substr($content, 0, $espacio);
        $content = $content;
        echo "";
        echo $content;
        echo "...";
        echo "";
   }
   else {
      echo "";
      echo $content;
      echo "";
   }
}

//Проверка на содержание http
function addhttp($url) {
    if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
        $url = "http://" . $url;
    }
    return $url;
}

//меню
register_nav_menus(array(
	'top' => 'Menu'
));

//хлебные крошки
function avon_breadcrumbs() {

  /* === ОПЦИИ === */
  $text['home'] = 'Главная'; // текст ссылки "Главная"
  $text['category'] = '%s'; // текст для страницы рубрики
  $text['search'] = 'Результаты поиска по запросу "%s"'; // текст для страницы с результатами поиска
  $text['tag'] = 'Записи с тегом "%s"'; // текст для страницы тега
  $text['author'] = 'Статьи автора %s'; // текст для страницы автора
  $text['404'] = 'Ошибка 404'; // текст для страницы 404
  $text['page'] = 'Страница %s'; // текст 'Страница N'
  $text['cpage'] = 'Страница комментариев %s'; // текст 'Страница комментариев N'

  $wrap_before = '<div class="breadcrumbs" itemscope itemtype="http://schema.org/BreadcrumbList">'; // открывающий тег обертки
  $wrap_after = '</div><!-- .breadcrumbs -->'; // закрывающий тег обертки
  $sep = '<span class="breadcrumbs__separator"> / </span>'; // разделитель между "крошками"
  $before = '<span class="breadcrumbs__current">'; // тег перед текущей "крошкой"
  $after = '</span>'; // тег после текущей "крошки"

  $show_on_home = 0; // 1 - показывать "хлебные крошки" на главной странице, 0 - не показывать
  $show_home_link = 1; // 1 - показывать ссылку "Главная", 0 - не показывать
  $show_current = 1; // 1 - показывать название текущей страницы, 0 - не показывать
  $show_last_sep = 1; // 1 - показывать последний разделитель, когда название текущей страницы не отображается, 0 - не показывать
  /* === КОНЕЦ ОПЦИЙ === */

  global $post;
  $home_url = home_url('/');
  $link = '<span itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
  $link .= '<a class="breadcrumbs__link" href="%1$s" itemprop="item"><span itemprop="name">%2$s</span></a>';
  $link .= '<meta itemprop="position" content="%3$s" />';
  $link .= '</span>';
  $parent_id = ( $post ) ? $post->post_parent : '';
  $home_link = sprintf( $link, $home_url, $text['home'], 1 );

  if ( is_home() || is_front_page() ) {

    if ( $show_on_home ) echo $wrap_before . $home_link . $wrap_after;

  } else {

    $position = 0;

    echo $wrap_before;

    if ( $show_home_link ) {
      $position += 1;
      echo $home_link;
    }

    if ( is_category() ) {
      $parents = get_ancestors( get_query_var('cat'), 'category' );
      foreach ( array_reverse( $parents ) as $cat ) {
        $position += 1;
        if ( $position > 1 ) echo $sep;
        echo sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
      }
      if ( get_query_var( 'paged' ) ) {
        $position += 1;
        $cat = get_query_var('cat');
        echo $sep . sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
        echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
      } else {
        if ( $show_current ) {
          if ( $position >= 1 ) echo $sep;
          echo $before . sprintf( $text['category'], single_cat_title( '', false ) ) . $after;
        } elseif ( $show_last_sep ) echo $sep;
      }

    } elseif ( is_search() ) {
      if ( get_query_var( 'paged' ) ) {
        $position += 1;
        if ( $show_home_link ) echo $sep;
        echo sprintf( $link, $home_url . '?s=' . get_search_query(), sprintf( $text['search'], get_search_query() ), $position );
        echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
      } else {
        if ( $show_current ) {
          if ( $position >= 1 ) echo $sep;
          echo $before . sprintf( $text['search'], get_search_query() ) . $after;
        } elseif ( $show_last_sep ) echo $sep;
      }

    } elseif ( is_year() ) {
      if ( $show_home_link && $show_current ) echo $sep;
      if ( $show_current ) echo $before . get_the_time('Y') . $after;
      elseif ( $show_home_link && $show_last_sep ) echo $sep;

    } elseif ( is_month() ) {
      if ( $show_home_link ) echo $sep;
      $position += 1;
      echo sprintf( $link, get_year_link( get_the_time('Y') ), get_the_time('Y'), $position );
      if ( $show_current ) echo $sep . $before . get_the_time('F') . $after;
      elseif ( $show_last_sep ) echo $sep;

    } elseif ( is_day() ) {
      if ( $show_home_link ) echo $sep;
      $position += 1;
      echo sprintf( $link, get_year_link( get_the_time('Y') ), get_the_time('Y'), $position ) . $sep;
      $position += 1;
      echo sprintf( $link, get_month_link( get_the_time('Y'), get_the_time('m') ), get_the_time('F'), $position );
      if ( $show_current ) echo $sep . $before . get_the_time('d') . $after;
      elseif ( $show_last_sep ) echo $sep;

    } elseif ( is_single() && ! is_attachment() ) {
      if ( get_post_type() != 'post' ) {
        $position += 1;
        $post_type = get_post_type_object( get_post_type() );
        if ( $position > 1 ) echo $sep;
        echo sprintf( $link, get_post_type_archive_link( $post_type->name ), $post_type->labels->name, $position );
        if ( $show_current ) echo $sep . $before . get_the_title() . $after;
        elseif ( $show_last_sep ) echo $sep;
      } else {
        $cat = get_the_category(); $catID = $cat[0]->cat_ID;
        $parents = get_ancestors( $catID, 'category' );
        $parents = array_reverse( $parents );
        $parents[] = $catID;
        foreach ( $parents as $cat ) {
          $position += 1;
          if ( $position > 1 ) echo $sep;
          echo sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
        }
        if ( get_query_var( 'cpage' ) ) {
          $position += 1;
          echo $sep . sprintf( $link, get_permalink(), get_the_title(), $position );
          echo $sep . $before . sprintf( $text['cpage'], get_query_var( 'cpage' ) ) . $after;
        } else {
          if ( $show_current ) echo $sep . $before . get_the_title() . $after;
          elseif ( $show_last_sep ) echo $sep;
        }
      }

    } elseif ( is_post_type_archive() ) {
      $post_type = get_post_type_object( get_post_type() );
      if ( get_query_var( 'paged' ) ) {
        $position += 1;
        if ( $position > 1 ) echo $sep;
        echo sprintf( $link, get_post_type_archive_link( $post_type->name ), $post_type->label, $position );
        echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
      } else {
        if ( $show_home_link && $show_current ) echo $sep;
        if ( $show_current ) echo $before . $post_type->label . $after;
        elseif ( $show_home_link && $show_last_sep ) echo $sep;
      }

    } elseif ( is_attachment() ) {
      $parent = get_post( $parent_id );
      $cat = get_the_category( $parent->ID ); $catID = $cat[0]->cat_ID;
      $parents = get_ancestors( $catID, 'category' );
      $parents = array_reverse( $parents );
      $parents[] = $catID;
      foreach ( $parents as $cat ) {
        $position += 1;
        if ( $position > 1 ) echo $sep;
        echo sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
      }
      $position += 1;
      echo $sep . sprintf( $link, get_permalink( $parent ), $parent->post_title, $position );
      if ( $show_current ) echo $sep . $before . get_the_title() . $after;
      elseif ( $show_last_sep ) echo $sep;

    } elseif ( is_page() && ! $parent_id ) {
      if ( $show_home_link && $show_current ) echo $sep;
      if ( $show_current ) echo $before . get_the_title() . $after;
      elseif ( $show_home_link && $show_last_sep ) echo $sep;

    } elseif ( is_page() && $parent_id ) {
      $parents = get_post_ancestors( get_the_ID() );
      foreach ( array_reverse( $parents ) as $pageID ) {
        $position += 1;
        if ( $position > 1 ) echo $sep;
        echo sprintf( $link, get_page_link( $pageID ), get_the_title( $pageID ), $position );
      }
      if ( $show_current ) echo $sep . $before . get_the_title() . $after;
      elseif ( $show_last_sep ) echo $sep;

    } elseif ( is_tag() ) {
      if ( get_query_var( 'paged' ) ) {
        $position += 1;
        $tagID = get_query_var( 'tag_id' );
        echo $sep . sprintf( $link, get_tag_link( $tagID ), single_tag_title( '', false ), $position );
        echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
      } else {
        if ( $show_home_link && $show_current ) echo $sep;
        if ( $show_current ) echo $before . sprintf( $text['tag'], single_tag_title( '', false ) ) . $after;
        elseif ( $show_home_link && $show_last_sep ) echo $sep;
      }

    } elseif ( is_author() ) {
      $author = get_userdata( get_query_var( 'author' ) );
      if ( get_query_var( 'paged' ) ) {
        $position += 1;
        echo $sep . sprintf( $link, get_author_posts_url( $author->ID ), sprintf( $text['author'], $author->display_name ), $position );
        echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
      } else {
        if ( $show_home_link && $show_current ) echo $sep;
        if ( $show_current ) echo $before . sprintf( $text['author'], $author->display_name ) . $after;
        elseif ( $show_home_link && $show_last_sep ) echo $sep;
      }

    } elseif ( is_404() ) {
      if ( $show_home_link && $show_current ) echo $sep;
      if ( $show_current ) echo $before . $text['404'] . $after;
      elseif ( $show_last_sep ) echo $sep;

    } elseif ( has_post_format() && ! is_singular() ) {
      if ( $show_home_link && $show_current ) echo $sep;
      echo get_post_format_string( get_post_format() );
    }

    echo $wrap_after;

  }
}
