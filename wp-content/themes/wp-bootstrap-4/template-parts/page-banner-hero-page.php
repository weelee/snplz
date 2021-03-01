<?php 
$image = wp_get_attachment_image_src (get_post_thumbnail_id ($post->ID), 'full'); 
if (!$image) {
  $parent_id = wp_get_post_parent_id ($post->ID);
  $image = wp_get_attachment_image_src (get_post_thumbnail_id ($parent_id), 'full'); 
}

if ($image):
?>
<div class="position-relative z-0 overflow-hidden">
  <div class="position-absolute z-1 w-100 h-100 bg-black-03"></div>
  <div 
    class="wh-banner-hero bg-img bg-pos-middle position-relative z-0"
    style="background-image:url('<?php echo $image[0]; ?>');"
  ></div>
  <div 
    class="position-absolute w-100 z-1"
    style="bottom:-5.75vw; left:0;"
  >
    <?php include get_template_directory () . '/assets/images/wave-content.svg'; ?>
  </div>
</div>
<?php endif; ?>