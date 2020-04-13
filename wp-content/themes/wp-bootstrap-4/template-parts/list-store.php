<?php

$wpb_all_query = new WP_Query (
  array (
    'post_type' => 'store', 
    'post_status' => 'publish', 
    'order' => 'ASC',
    'orderby' => 'title',
    'posts_per_page' => -1,
  )
); 
if ($wpb_all_query->have_posts()): 
?>
        <div class="row my-4">
          <!-- the loop -->
<?php 
while ($wpb_all_query->have_posts()): 
$wpb_all_query->the_post(); 
$category = get_field ('store_category');
$image = get_field ('store_logo');
$address = get_field ('store_address');
$phone = get_field ('store_phone');
$website = get_field ('store_website');
?>
          <div 
            class="col-12 col-sm-6 col-md-4 col-xl-3 mb-4" 
            data-cat="<?php echo $category['value']; ?>"
            data-alpha="<?php echo substr (strtolower (get_the_title()), 0, 1); ?>"
          >
            <div class="p-3 bg-white rounded-lg shadow h-100 d-flex flex-column">
              <div class="flex-grow-1 d-flex align-items-center"><?php if ($image): ?><a href="<?php the_permalink(); ?>"><img class="img-fluid mb-2" src="<?php echo $image['url']; ?>"></a><?php endif; ?></div>
              <div class="flex-grow-0">
                <div><a href="<?php the_permalink(); ?>"><b><?php the_title(); ?></b></a></div>
                <div class="text-muted"><small><?php echo $address; ?></small></div>
                <div class="text-muted"><small><?php if ($phone) { echo $phone; } ?></small></div>
                <div class="text-muted"><?php if ($website): ?><a target="_blank" href="<?php echo $website; ?>"><small>Visit website</small></a><?php else: ?>&nbsp;<?php endif; ?></div>
              </div>
            </div>                
          </div>
<?php wp_reset_query(); ?><?php endwhile; ?>
          <!-- end of the loop -->
        </div>

<?php 
wp_reset_postdata ();
else: 
?>
        <p><?php _e ('No stores found.'); ?></p>
<?php 
endif; 
?>
