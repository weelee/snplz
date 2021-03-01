<?php 
$ID_PARENT = 92;
$image = wp_get_attachment_image_src (get_post_thumbnail_id ($post->ID), 'full');
if (!$image) {
  $image = wp_get_attachment_image_src (get_post_thumbnail_id ($ID_PARENT), 'full');
}
if ($image):
?>
<div class="position-relative z-0 overflow-hidden">
  <div 
    class="bg-img bg-pos-middle position-relative z-0 ml-auto wh-hero-store"
    style="background-image:url('<?php echo $image[0]; ?>');"
  ></div>
  <div 
    class="position-absolute w-100 z-1 wh-wave-store overflow-hidden"
    style="top:0; left:0;"
  >
    <?php include get_template_directory () . '/assets/images/wave-store.svg'; ?>
  </div>
</div>
<?php endif; ?>