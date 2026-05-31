<?php get_header(); ?>

<section class="single-room-wrapper py-5">
  <div class="container">

    <?php if ( isset($_GET['booking']) && $_GET['booking'] == 'success' ) : ?>
      <div class="alert mb-5 p-4 rounded-4 text-center"
           style="background:#fff8f0; border-left:4px solid #caa169;">
        <i class="fa-solid fa-circle-check mb-2" style="font-size:2.5rem; color:#caa169;"></i>
        <h4 class="fw-bold mt-2">Booking Confirmed!</h4>
        <p class="text-muted mb-0">Our management team will contact you via email shortly.</p>
      </div>
    <?php endif; ?>

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post();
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

    <div class="row g-5">

      <!-- LEFT — Room Info -->
      <div class="col-lg-7">

        <!-- Room Image -->
        <?php if ( has_post_thumbnail() ) : ?>
          <img src="<?php the_post_thumbnail_url('full'); ?>"
               class="img-fluid rounded-4 shadow w-100"
               style="max-height:420px; object-fit:cover;"
               alt="<?php the_title(); ?>">
        <?php else : ?>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/room/room1.webp"
               class="img-fluid rounded-4 shadow w-100"
               style="max-height:420px; object-fit:cover;"
               alt="<?php the_title(); ?>">
        <?php endif; ?>

        <!-- Room Title -->
        <h2 class="fw-bold mt-4 mb-3"><?php the_title(); ?></h2>

        <!-- Badges -->
        <div class="d-flex flex-wrap gap-2 mb-4">
          <?php if ( $type ) : ?>
            <span class="badge px-3 py-2 rounded-pill"
                  style="background:#caa169; color:#fff; font-size:0.85rem;">
              <i class="fa fa-bed me-1"></i>
              <?php echo esc_html( $type_labels[$type] ?? ucfirst($type) ); ?>
            </span>
          <?php endif; ?>

          <span class="badge px-3 py-2 rounded-pill"
                style="background: <?php echo $bath === 'yes' ? '#198754' : '#6c757d'; ?>; color:#fff; font-size:0.85rem;">
            <i class="fa fa-shower me-1"></i>
            <?php echo $bath === 'yes' ? 'Private Bathroom' : 'Shared Bathroom'; ?>
          </span>

          <span class="badge px-3 py-2 rounded-pill"
                style="background: <?php echo $kitchen === 'yes' ? '#0d6efd' : '#6c757d'; ?>; color:#fff; font-size:0.85rem;">
            <i class="fa fa-utensils me-1"></i>
            <?php echo $kitchen === 'yes' ? 'Kitchen Included' : 'No Kitchen'; ?>
          </span>
        </div>

        <!-- Room Description -->
        <div class="room-description lh-lg text-muted">
          <?php the_content(); ?>
        </div>

        <!-- Amenities List -->
        <div class="mt-4 p-4 rounded-4" style="background:#fff8f0;">
          <h5 class="fw-bold mb-3">Room Amenities</h5>
          <div class="row">
            <div class="col-6">
              <ul class="list-unstyled small">
                <li class="mb-2"><i class="fa fa-wifi me-2" style="color:#caa169;"></i> Free High Speed Wi-Fi</li>
                <li class="mb-2"><i class="fa fa-tv me-2" style="color:#caa169;"></i> Smart TV</li>
                <li class="mb-2"><i class="fa fa-snowflake me-2" style="color:#caa169;"></i> Air Conditioning</li>
              </ul>
            </div>
            <div class="col-6">
              <ul class="list-unstyled small">
                <li class="mb-2"><i class="fa fa-concierge-bell me-2" style="color:#caa169;"></i> Room Service</li>
                <li class="mb-2"><i class="fa fa-car me-2" style="color:#caa169;"></i> Free Parking</li>
                <li class="mb-2"><i class="fa fa-shield-alt me-2" style="color:#caa169;"></i> 24/7 Security</li>
              </ul>
            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT — Booking Form -->
      <div class="col-lg-5">
        <div class="card border-0 shadow rounded-4 p-4 sticky-top" style="top:20px;">

          <!-- Price -->
          <div class="text-center mb-4">
            <h5 class="text-muted mb-1">Price Per Night</h5>
            <h2 class="fw-bold" style="color:#caa169;">
              $<?php echo esc_html($price); ?>
              <span class="fs-6 text-muted fw-normal">/ Night</span>
            </h2>
          </div>

          <hr>

          <h5 class="fw-bold text-center mb-4">Reserve This Room</h5>

          <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="POST">
            <?php wp_nonce_field( 'hotel_book_action', 'hotel_book_nonce' ); ?>
            <input type="hidden" name="action"    value="submit_booking_request">
            <input type="hidden" name="room_name" value="<?php the_title(); ?>">

            <div class="mb-3">
              <label class="form-label fw-bold">Full Name</label>
              <input type="text" name="guest_name" class="form-control"
                     placeholder="John Doe" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Email Address</label>
              <input type="email" name="guest_email" class="form-control"
                     placeholder="john@example.com" required>
            </div>

            <div class="row mb-3">
              <div class="col-6">
                <label class="form-label fw-bold">Check-in</label>
                <input type="date" name="check_in" class="form-control"
                       required min="<?php echo date('Y-m-d'); ?>">
              </div>
              <div class="col-6">
                <label class="form-label fw-bold">Check-out</label>
                <input type="date" name="check_out" class="form-control"
                       required min="<?php echo date('Y-m-d'); ?>">
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-bold">Guests</label>
              <select name="guests" class="form-select">
                <option value="1">1 Person</option>
                <option value="2">2 Persons</option>
                <option value="3">3 Persons</option>
                <option value="4">4 Persons</option>
              </select>
            </div>

            <button type="submit" name="submit_booking_request"
                    class="main-btn w-100 py-2 border-0">
              Confirm Reservation
            </button>
          </form>

          <!-- Back Link -->
          <div class="text-center mt-3">
            <a href="<?php echo home_url(); ?>"
               class="text-decoration-none small"
               style="color:#caa169;">
              ← Back to Home
            </a>
          </div>

        </div>
      </div>

    </div>

    <?php endwhile; endif; ?>
  </div>
</section>

<?php get_footer(); ?>