<?php

$qarr = Array (
  'post_type' => 'event', 
  'post_status' => 'publish', 
  'posts_per_page' => -1,
  'order' => 'DESC',
  'orderby' => 'date',
);

$query = new WP_Query ($qarr);
$posts = $query->posts;
wp_reset_query();

if (count ($posts) > 0):
?>
<div class="my-5">
  <h2 class="mb-4">Events</h2>
  
  <div class="snplz-slick-event z-0 bg-black-08 text-white position-relative rounded-xl shadow">
<?php
$events = [];

foreach ($posts as $post):
  $image = get_field ('event_image', $post->ID);

  $events[] = Array (
    'title' => $post->post_title,
    'subtitle' => get_field ('event_subtitle', $post->ID),
    'image' => $image['url'],
    'datend' => get_field ('event_date_end', $post->ID),
    'link' => get_permalink ($post->ID),
  );
endforeach;

foreach ($events as $slide):
?>
    <div class="wh-slick-item-event position-relative align-top">
      <div 
        class="position-relative position-md-absolute w-100 wh-slick-item-event-image bg-img z-0"
        style="background-image:url('<?php echo $slide['image']; ?>');"
      ></div>
      <div class="px-3 px-md-4 bg-md-black-075 d-flex flex-column position-relative py-4 py-md-5 pos-item-desc z-1">
        <div class="flex-grow-1">
          <h4 class="mb-4"><b><?php echo $slide['title']; ?></b></h4>
          <div class="mb-4"><?php echo nl2br ($slide['subtitle']); ?></div>
        </div>
        <div class="flex-shrink-0">
          <a class="text-white" href="<?php echo $slide['link']; ?>">
            <span>Find out more</span>
            <img class="ml-2 d-inline" style="width:1.5rem;" src="<?php echo get_template_directory_uri(); ?>/assets/images/caret_right.svg">
          </a>
        </div>
      </div>
    </div>
<?php
endforeach;
?>
  </div>
  <script>
      jQuery (document).ready (
        function ($) {
          $('.snplz-slick-event').slick (
            {
              infinite: true,
              autoplay: true,
            }
          );
        }
      );
    </script>
<?php
endif;