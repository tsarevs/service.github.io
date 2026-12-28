<?php get_header(); ?>

<?php
if(get_current_blog_id()==1){
  get_template_part('index/rep');
}else if(get_current_blog_id()==2){
  get_template_part('index/sl');
}
?>

<?php get_footer(); ?>
