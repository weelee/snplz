<?php
$slides = [];

$carray = Array (
  'post_type' => 'slide', 
  'post_status' => 'publish', 
  'order' => 'ASC',
);
$cuery = new WP_Query ($carray);
$postslides = $cuery->posts;
wp_reset_query();

foreach ($postslides as $slide) {
  $show = get_field ('slide_show', $slide->ID);
  if (count ($show) > 0) {
    $lg = get_field ('slide_image_deskop', $slide->ID);
    $sm = get_field ('slide_image_phone', $slide->ID);
    $heading = get_field ('slide_attach_welcome', $slide->ID);
    $slides[] = Array (
      'id' => $slide->ID,
      'title' => $slide->post_title,
      'image_lg' => $lg['url'],
      'image_sm' => $sm ? $sm['url'] : $lg['url'],
      'heading' => $heading != NULL
    );    
  }
}

if (count ($slides) > 0):
?>
<div class="snplz-slick z-0">
<?php 
  foreach ($slides as $slide):
?>
  <div class="wh-slick-item position-relative">
    <div 
      class="position-absolute w-100 h-100 bg-img bg-pos-middle d-none d-sm-block"
      style="background-image:url('<?php echo $slide['image_lg']; ?>');"
    ></div>
    <div 
      class="position-absolute w-100 h-100 bg-img d-sm-none"
      style="background-image:url('<?php echo $slide['image_sm']; ?>');"
    ></div>
    <?php if ($slide['heading'] == true) { get_template_part ('template-parts/heading-welcome', 'landing-slick-carousel'); } ?>
  </div>
<?php 
  endforeach;
?>
</div>
<div class="position-relative z-1">
  <div class="position-absolute w-100 min-w-wave h-wave-slick overflow-hidden" style="bottom:0; right:0;">
    <?php include get_template_directory () . '/assets/images/wave-top.svg'; ?>
  </div>
</div>
<div id="snplz-slick-dots" class="position-relative z-1 snplz-slick-dots"></div>
<script>
  jQuery (document).ready (
    function ($) {
      $('.snplz-slick').slick (
        {
          dots: true,
          appendDots: "#snplz-slick-dots",
          infinite: true,
          arrows: false,
          autoplay: true,
        }
      );
    }
  );
</script>
<?php 
endif;
?>
