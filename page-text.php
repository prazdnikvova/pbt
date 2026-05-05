<?php
/*
Template Name: Text Page
*/
?>

<?php get_header(); ?>
<?php if (function_exists('pbt_the_breadcrumbs')) { pbt_the_breadcrumbs(); } ?>
<section class="text">
  <div class="container">
    <?php the_content(); ?>
  </div>
</section>

<?php get_footer(); ?>
