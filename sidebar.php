<?php
global $post; $post_ID = $post->ID; $cat = get_the_category($post_ID); $cat_ID = $cat[0]->cat_ID ;
?>
<h2><?php echo get_cat_name($cat_ID); ?></h2>
<ul>
<?php $posts_new = get_posts('numberposts=25&category='.$cat_ID);
foreach ($posts_new as $post_new) :
if (($post_new->ID)==($post_ID)) {
	$class = ' class="active"';
}else{
	$class = '';
}
	$link_start = '<a href="'.get_permalink($post_new->ID).'">';
	$link_end = '</a>';
	$iconoff = '';

$iconsi = get_post_meta( $post_new->ID, 'icons', true );

echo '<li'.$class.'>'.$link_start.''.$post_new->post_title.''.$link_end.'</li>';
endforeach;  ?>
</ul>
