<?php get_header(); ?>

<section class="rooms-archive-wrapper py-5">
  <div class="container">

    <!-- Section Title -->
    <div class="row mb-4">
      <div class="col-12 text-center section-title">
        <h6>Find Your Perfect Stay</h6>
        <h3>Available Rooms</h3>
      </div>
    </div>

    <?php
    $c_in   = sanitize_text_field( $_GET['c_in']   ?? '' );
    $c_out  = sanitize_text_field( $_GET['c_out']  ?? '' );
    $r_type = sanitize_text_field( $_GET['r_type'] ?? '' );
    ?>

    <!-- Search Info Bar -->
    <?php if ( $c_in || $c_out || $r_type ) : ?>
    <div class="mb-4 px-4 py-3 rounded-3" style="background:#fff8f0; border-left:4px solid #caa169;">
      <strong>Search Results:</strong>
      <?php if ( $c_in ) : ?>
        &nbsp; Check-in: <strong><?php echo esc_html($c_in); ?></strong>
      <?php endif; ?>
      <?php if ( $c_out ) : ?>
        &nbsp;|&nbsp; Check-out: <strong><?php echo esc_html($c_out); ?></strong>
      <?php endif; ?>
      <?php if ( $r_type ) :
        $labels = array( 'single'=>'Single Bed', 'double'=>'Double Bed', 'family'=>'Family Bed' );
      ?>
        &nbsp;|&nbsp; Type: <strong><?php echo esc_html( $labels[$r_type] ?? $r_type ); ?></strong>
      <?php endif; ?>
      &nbsp;&nbsp;
      <a href="<?php echo home_url(); ?>" class="text-decoration-none small" style="color:#caa169;">
        ✕ Clear Search
      </a>
    </div>
    <?php endif; ?>

    <!-- Rooms Grid -->
    <div class="row mt-4">
      <?php
      $args = array(
          'post_type'      => 'rooms',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
      );

      if ( ! empty( $r_type ) ) {
          $args['meta_query'] = array(
              array(
                  'key'     => '_room_type',
                  'value'   => $r_type,
                  'compare' => '=',
              ),
          );
      }

      $search_query = new WP_Query( $args );

      if ( $search_query->have_posts() ) :
          while ( $search_query->have_posts() ) : $search_query->the_post();
              $price   = get_post_meta( get_the_ID(), '_room_price',   true );
              $type    = get_post_meta( get_the_ID(), '_room_type',    true );
              $bath    = get_post_meta( get_the_ID(), '_room_bath',    true );
              $kitchen = get_post_meta( get_the_ID(), '_room_kitchen', true );
              $type_labels = array(
                  'single' => 'Single Bed Room',
                  'double' => 'Double Bed Room',
                  'family' => 'Family Bed Room',
              );
      ?>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow rounded-4 overflow-hidden h-100">

          <!-- Room Image -->
          <?php if ( has_post_thumbnail() ) : ?>
            <img src="<?php the_post_thumbnail_url('large'); ?>"
                 class="card-img-top"
                 style="height:220px; object-fit:cover;"
                 alt="<?php the_title(); ?>">
          <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/room/room1.webp"
                 class="card-img-top"
                 style="height:220px; object-fit:cover;"
                 alt="<?php the_title(); ?>">
          <?php endif; ?>

          <!-- Room Details -->
          <div class="card-body p-4">
            <h5 class="fw-bold mb-2"><?php the_title(); ?></h5>
            <p class="text-muted small mb-3"><?php the_excerpt(); ?></p>

            <!-- Amenities -->
            <ul class="list-unstyled small mb-3">
              <?php if ( $type ) : ?>
                <li class="mb-1">
                  <i class="fa fa-bed me-2" style="color:#caa169;"></i>
                  <?php echo esc_html( $type_labels[$type] ?? ucfirst($type) ); ?>
                </li>
              <?php endif; ?>
              <?php if ( $bath === 'yes' ) : ?>
                <li class="mb-1">
                  <i class="fa fa-shower me-2" style="color:#caa169;"></i>
                  Attached Bathroom
                </li>
              <?php endif; ?>
              <?php if ( $kitchen === 'yes' ) : ?>
                <li class="mb-1">
                  <i class="fa fa-utensils me-2" style="color:#caa169;"></i>
                  Kitchen Included
                </li>
              <?php endif; ?>
            </ul>

            <!-- Price -->
            <p class="fw-bold mb-0" style="color:#caa169; font-size:1.2rem;">
              $<?php echo esc_html($price); ?>
              <span class="text-muted fs-6 fw-normal">/ Night</span>
            </p>
          </div>

          <!-- Book Now Button -->
          <div class="card-footer bg-white border-0 px-4 pb-4">
            <a href="<?php the_permalink(); ?>" class="main-btn  w-100">Book This Variation Now</a>
          </div>

        </div>
      </div>
      <?php endwhile; wp_reset_postdata();

      else : ?>
        <!-- No Rooms Found -->
        <div class="col-12 text-center py-5">
          <div class="p-5 rounded-4 mx-auto"
               style="max-width:600px; border:2px dashed #caa169;">
            <i class="fa-solid fa-circle-exclamation mb-3"
               style="font-size:3rem; color:#caa169;"></i>
            <h4 class="fw-bold mt-3">No Rooms Found</h4>
            <p class="text-muted">Is filter k mutabiq koi room available nahi hai.</p>
            <a href="<?php echo home_url(); ?>" class="main-btn mt-3 d-inline-block">
              Back to Home
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<?php get_footer(); ?>