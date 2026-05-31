<?php get_header(); ?>

<!-- Banner / Hero Section -->
<section id="home" class="banner-wrapper p-0">
  <div class="swiper MySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/images/slider/slider2.webp')">
        <div class="slider-caption text-center">
          <div>
            <h1>Welcome to hotel in Dubai</h1>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Velit eius itaque harum excepturi consectetur molestiae quia accusantium aliquam sint, molestias error esse reiciendis accusamus et maiores aspernatur facilis laboriosam modi?</p>
          </div>
        </div>
      </div>
      <div class="swiper-slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/images/slider/slider1.webp')">
        <div class="slider-caption text-center">
          <div>
            <h1>Welcome to hotel in Dubai</h1>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Velit eius itaque harum excepturi consectetur molestiae quia accusantium aliquam sint, molestias error esse reiciendis accusamus et maiores aspernatur facilis laboriosam modi?</p>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-pagination"></div>
  </div>

  <div class="container booking-area rounded-2">
    <form class="row" action="<?php echo esc_url( get_post_type_archive_link( 'rooms' ) ); ?>" method="get">
      <div class="col-lg mb-3 mb-lg-0">
        <input type="date" name="c_in" class="form-control" required />
      </div>
      <div class="col-lg mb-3 mb-lg-0">
        <input type="date" name="c_out" class="form-control" required />
      </div>
      <div class="col-lg mb-3 mb-lg-0">
        <select name="r_type" class="form-select">
          <option value="" selected>Room Type</option>
          <option value="single">Single Bedroom</option>
          <option value="double">Double Bedroom</option>
          <option value="family">Family Bedroom</option>
        </select>
      </div>
      <div class="col-lg mb-3 mb-lg-0">
        <select name="r_facility" class="form-select">
          <option value="" selected>Facilities</option>
          <option value="attached_kitchen">Attached Kitchen</option>
          <option value="attached_bath">Attached Bath</option>
          <option value="kitchen_bath">Attached Kitchen & Bath</option>
        </select>
      </div>
      <div class="col-lg mb-3 mb-lg-0">
        <button type="submit" class="main-btn rounded-2 px-lg-2 w-100 border-1 h-100 ">Check Availability</button>
      </div>
    </form>
</div>
</section>

<!-- About Section -->
<section id="about" class="about-wrapper">
  <div class="container">
    <div class="row flex-lg-row flex-column-reverse">
      <div class="col-lg-6 text-center text-lg-start">
        <h3>Welcome to <span>Hotel <br class="d-none d-lg-block" /> the haven</span> of your weekend</h3>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae hic modi voluptatum iste, sunt saepe ut veritatis, cupiditate quos culpa soluta quasi maiores, tempora deserunt ratione laudantium vel dolor! Vel!</p>
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Deleniti deserunt, sit unde quae non veritatis voluptatum! Quas quaerat assumenda error.</p>
        <a href="#" class="main-btn mt-4">Explore</a>
      </div>
      <div class="col-lg-6 mb-4 mb-lg-0 ps-lg-4 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/about-img.svg" class="img-fluid" alt="About" />
      </div>
    </div>
  </div>
</section>

<!-- Rooms Section -->
<section id="rooms" class="rooms-wrapper">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-12 section-title text-center m-5">
        <h6>What I can do for you</h6>
        <h3>Our Favorite Rooms</h3>
      </div>
    </div>
    <div class="row m-0">
      <?php
      $rooms_query = new WP_Query( array( 'post_type' => 'rooms', 'posts_per_page' => 3, 'post_status' => 'publish' ) );
      if ( $rooms_query->have_posts() ) :
          while ( $rooms_query->have_posts() ) : $rooms_query->the_post();
              $price = get_post_meta( get_the_ID(), '_room_price', true );
      ?>
      <div class="col-md-4 mb-4 mb-lg-0">
        <div class="rooms-item">
          <?php if ( has_post_thumbnail() ) {
              the_post_thumbnail( 'full', array( 'class' => 'img-fluid' ) );
          } else { ?>
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/room/room1.webp" class="img-fluid" alt="Room">
          <?php } ?>
          <div class="room-item-wrap">
            <div class="room-content">
              <h5 class="text-white mb-lg-5 text-decoration-underline"><?php the_title(); ?></h5>
              <div class="text-white mb-3 small"><?php the_excerpt(); ?></div>
              <p class="text-white fw-bold mt-lg-4">$<?php echo esc_html( $price ); ?> / Per Night</p>
              <!-- Book Now button — form se connect hoga -->
              <a href="#booking-form"
                 class="main-btn border-white text-white mt-lg-5 book-now-btn"
                 data-room="<?php the_title(); ?>"
                 data-price="<?php echo esc_attr( $price ); ?>">
                Book Now
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; wp_reset_postdata(); else : ?>
          <div class="col-12 text-center my-5 py-5 bg-light rounded-4 mx-auto" style="max-width:750px; border: 2px dashed #caa169 !important;">
              <i class="fa-solid fa-circle-exclamation mb-3" style="font-size:3.5rem; color:#caa169;"></i>
              <h3 class="fw-bold text-dark">Listing Not Available</h3>
              <p class="text-muted">Abhi database mein koi active room post nahi hai. Naye rooms dashboard se create hotay hi yahan display ho jayenge.</p>
          </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================= -->
<!-- BOOKING FORM SECTION — NAY SECTION ADD KIYA  -->
<!-- ============================================= -->
<section id="booking-form" class="booking-form-wrapper py-5 bg-light">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 section-title text-center mb-5">
        <h6>Reserve Your Stay</h6>
        <h3>Book a Room</h3>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <?php
        // Form submit handle
        if ( isset( $_POST['hotel_book_nonce'] ) &&
             wp_verify_nonce( $_POST['hotel_book_nonce'], 'hotel_book_action' ) ) {

            $room_name   = sanitize_text_field( $_POST['room_name']   ?? '' );
            $guest_name  = sanitize_text_field( $_POST['guest_name']  ?? '' );
            $guest_email = sanitize_email(      $_POST['guest_email'] ?? '' );
            $check_in    = sanitize_text_field( $_POST['check_in']    ?? '' );
            $check_out   = sanitize_text_field( $_POST['check_out']   ?? '' );
            $guests      = intval(              $_POST['guests']       ?? 1  );

            $booking_id = wp_insert_post( array(
                'post_type'   => 'booking',
                'post_title'  => $guest_name . ' - ' . $room_name,
                'post_status' => 'publish',
            ) );

            if ( $booking_id ) {
                update_post_meta( $booking_id, 'booking_room',  $room_name   );
                update_post_meta( $booking_id, 'guest_name',    $guest_name  );
                update_post_meta( $booking_id, 'guest_email',   $guest_email );
                update_post_meta( $booking_id, 'check_in',      $check_in    );
                update_post_meta( $booking_id, 'check_out',     $check_out   );
                update_post_meta( $booking_id, 'guests_count',  $guests      );
                update_post_meta( $booking_id, 'booking_status','pending'    );

                echo '<div class="alert alert-success text-center fw-bold">
                        ✅ Booking confirmed! We will contact you at <strong>'
                        . esc_html( $guest_email ) .
                        '</strong> shortly.
                      </div>';
            }
        }
        ?>

        <div class="card shadow border-0 rounded-4 p-4 p-lg-5">
          <form method="POST" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
    <?php wp_nonce_field( 'hotel_book_action', 'hotel_book_nonce' ); ?>
    
    <!-- Hidden field — WordPress ko batao kaunsa action hai -->
    <input type="hidden" name="action" value="submit_booking_request">

    <div class="mb-3">
        <label class="form-label fw-bold">Selected Room</label>
        <input type="text" name="room_name" id="selected-room"
               class="form-control" placeholder="Click Book Now on any room above" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Your Name</label>
        <input type="text" name="guest_name" class="form-control" 
               placeholder="Enter your full name" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Email Address</label>
        <input type="email" name="guest_email" class="form-control" 
               placeholder="Enter your email" required>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Check-in Date</label>
            <input type="date" name="check_in" class="form-control" required
                   min="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Check-out Date</label>
            <input type="date" name="check_out" class="form-control" required
                   min="<?php echo date('Y-m-d'); ?>">
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-bold">Number of Guests</label>
        <select name="guests" class="form-select">
            <option value="1">1 Person</option>
            <option value="2">2 Persons</option>
            <option value="3">3 Persons</option>
            <option value="4">4 Persons</option>
        </select>
    </div>

    <!-- Yeh name zaruri hai — handler isi se trigger hota hai -->
    <button type="submit" name="submit_booking_request" 
            class="main-btn w-100 py-2 border-0">
        Confirm Booking
    </button>
</form>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- Services Section -->
<section id="services" class="service-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 section-title text-center m-5">
        <h6>We Are Here For You</h6>
        <h3>Our Awesome Services</h3>
      </div>
    </div>
    <div class="row align-items-center service-item-wrap">
      <div class="col-lg-7 p-lg-0">
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="spa" role="tabpanel"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service1.webp" alt="Spa" /></div>
          <div class="tab-pane fade" id="restaurent" role="tabpanel"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service2.webp" alt="Restaurant" /></div>
          <div class="tab-pane fade" id="swimming" role="tabpanel"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service3.webp" alt="Swimming" /></div>
          <div class="tab-pane fade" id="conference" role="tabpanel"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service6.webp" alt="Conference" /></div>
        </div>
      </div>
      <div class="col-lg-5 position-relative">
        <div class="service-menu-area">
          <ul class="nav">
            <li><a data-bs-toggle="tab" href="#spa" class="active"><span class="service-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service-icon1.webp" alt="" /></span><h5>Spa, beauty & Health</h5><p><span>Spa and beauty</span> luptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia</p></a></li>
            <li><a data-bs-toggle="tab" href="#restaurent"><span class="service-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service-icon2.webp" alt="" /></span><h5>Restaurent</h5><p><span>Restaurent</span> luptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia</p></a></li>
            <li><a data-bs-toggle="tab" href="#swimming"><span class="service-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service-icon3.webp" alt="" /></span><h5>Swimming</h5><p><span>Swimming</span> luptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia</p></a></li>
            <li><a data-bs-toggle="tab" href="#conference"><span class="service-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/services/service-icon4.webp" alt="" /></span><h5>Conference</h5><p><span>Conference</span> luptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia</p></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Counter -->
  <div class="counter mt-5">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-3 mb-lg-0 mb-md-0 mb-5">
          <h1><span id="count1">0</span>+</h1>
          <p>Happy Clients</p>
        </div>
        <div class="col-md-3 mb-lg-0 mb-md-0 mb-5">
          <h1><span id="count2">0</span>+</h1>
          <p>New Friendships</p>
        </div>
        <div class="col-md-3 mb-lg-0 mb-md-0 mb-5">
          <h1><span id="count3">0</span>+</h1>
          <p>Five Star Rating</p>
        </div>
        <div class="col-md-3 mb-lg-0 mb-md-0 mb-5">
          <h1><span id="count4">0</span>+</h1>
          <p>Served Breakfast</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section id="team" class="team-wrapper py-5">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 section-title text-center mb-5">
        <h6>What I Can Do For You</h6>
        <h3>Our Special Staff</h3>
      </div>
    </div>
    <div class="row m-0">
      <div class="col-md-3 mb-4 mb-lg-0">
        <div class="team-items text-center">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/team/team1.webp" class="img-fluid" alt="Will Jacks">
          <div class="team-content mt-3"><h3>Will Jacks</h3></div>
        </div>
      </div>
      <div class="col-md-3 mb-4 mb-lg-0">
        <div class="team-items text-center">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/team/team2.webp" class="img-fluid" alt="John">
          <div class="team-content mt-3"><h3>John</h3></div>
        </div>
      </div>
      <div class="col-md-3 mb-4 mb-lg-0">
        <div class="team-items text-center">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/team/team3.webp" class="img-fluid" alt="William">
          <div class="team-content mt-3"><h3>William</h3></div>
        </div>
      </div>
      <div class="col-md-3 mb-4 mb-lg-0">
        <div class="team-items text-center">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/team/team4.webp" class="img-fluid" alt="Sanam">
          <div class="team-content mt-3"><h3>Sanam</h3></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="gallery-wrapper py-5">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 section-title text-center mb-5">
        <h6>Best Picture Of Our Hotel</h6>
        <h3>Our Awesome Gallery</h3>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-lg-3 col-md-6 gallery-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/gallery/1.webp" class="img-fluid w-100" alt="Gallery 1">
        <div class="gallery-content"></div>
      </div>
      <div class="col-lg-3 col-md-6 gallery-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/gallery/2.webp" class="img-fluid w-100" alt="Gallery 2">
        <div class="gallery-content"></div>
      </div>
      <div class="col-lg-3 col-md-6 gallery-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/gallery/3.webp" class="img-fluid w-100" alt="Gallery 3">
        <div class="gallery-content"></div>
      </div>
      <div class="col-lg-3 col-md-6 gallery-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/gallery/4.webp" class="img-fluid w-100" alt="Gallery 4">
        <div class="gallery-content"></div>
      </div>
      <div class="col-md-6 gallery-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/gallery/5.webp" class="img-fluid w-100" alt="Gallery 5">
        <div class="gallery-content"></div>
      </div>
      <div class="col-md-6 gallery-item">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/gallery/6.webp" class="img-fluid w-100" alt="Gallery 6">
        <div class="gallery-content"></div>
      </div>
    </div>
  </div>
</section>

<!-- Pricing Section -->
<section id="price" class="price-wrapper py-5">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 section-title text-center mb-5">
        <h6>Best & Affordable Of Our Hotel Price</h6>
        <h3>Our Booking Package</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/room/room2.webp" class="card-img-top img-fluid rounded-3 mb-3" alt="Package 1">
          <h4 class="fw-bold mb-3">Basic Stay</h4>
          <h2 class="text-warning fw-bold mb-4">$150<span class="fs-6 text-muted">/Night</span></h2>
          <ul class="list-group list-group-flush mb-4 small fw-bold">
            <li class="list-group-item border-0">1 Bedroom With Bath & Kitchen</li>
            <li class="list-group-item border-0">Free High Speed Wi-Fi</li>
            <li class="list-group-item border-0">Normal Room Service</li>
          </ul>
          <a href="#booking-form" class="main-btn btn-sm w-100 book-now-btn"
             data-room="Basic Stay" data-price="150">Book Now</a>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow rounded-4 text-center p-4" style="border: 2px solid #caa169 !important;">
          <span class="badge bg-warning text-dark align-self-center mb-2 px-3 py-2">POPULAR</span>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/room/room1.webp" class="card-img-top img-fluid rounded-3 mb-3" alt="Package 2">
          <h4 class="fw-bold mb-3">Deluxe Suite</h4>
          <h2 class="text-warning fw-bold mb-4">$250<span class="fs-6 text-muted">/Night</span></h2>
          <ul class="list-group list-group-flush mb-4 small fw-bold">
            <li class="list-group-item border-0">2 Bedrooms With Bath & Kitchen</li>
            <li class="list-group-item border-0">Free Wi-Fi & Smart TV</li>
            <li class="list-group-item border-0">Premium 24/7 Dining Service</li>
          </ul>
          <a href="#booking-form" class="main-btn btn-sm w-100 book-now-btn"
             data-room="Deluxe Suite" data-price="250">Book Now</a>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/room/room3.webp" class="card-img-top img-fluid rounded-3 mb-3" alt="Package 3">
          <h4 class="fw-bold mb-3">Royal Family</h4>
          <h2 class="text-warning fw-bold mb-4">$350<span class="fs-6 text-muted">/Night</span></h2>
          <ul class="list-group list-group-flush mb-4 small fw-bold">
            <li class="list-group-item border-0">3 Bedrooms With Bath & Kitchen</li>
            <li class="list-group-item border-0">All Premium Facilities</li>
            <li class="list-group-item border-0">Free Gym & Spa Access</li>
          </ul>
          <a href="#booking-form" class="main-btn btn-sm w-100 book-now-btn"
             data-room="Royal Family" data-price="350">Book Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Blog Section -->
<section id="blog" class="blog-wrapper pb-0 py-5 bg-light">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 section-title text-center mb-5">
        <h6>Say Hello To Our Visitors</h6>
        <h3>Our Blog</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card p-0 border-0 rounded-0">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/blog/blog1.webp" alt="Blog 1">
          <div class="blog-content bg-white p-4">
            <h5 class="text-decoration-underline mb-4">Relax Zone</h5>
            <h6>By Admin - June 09, 2024</h6>
            <p class="mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Atque, ipsam?</p>
            <a href="#" class="main-btn mt-2">Read More</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="card p-0 border-0 rounded-0">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/blog/blog2.webp" alt="Blog 2">
          <div class="blog-content bg-white p-4">
            <h5 class="text-decoration-underline mb-4">Relax Zone</h5>
            <h6>By Admin - June 09, 2024</h6>
            <p class="mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Atque, ipsam?</p>
            <a href="#" class="main-btn mt-2">Read More</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Partners Slider -->
  <div class="our-partner-slider mt-5">
    <div class="container swiper our-partner">
      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/partners/brand1.webp" alt="Partner 1"></div>
        <div class="swiper-slide"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/partners/brand2.webp" alt="Partner 2"></div>
        <div class="swiper-slide"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/partners/brand3.webp" alt="Partner 3"></div>
        <div class="swiper-slide"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/partners/brand4.webp" alt="Partner 4"></div>
        <div class="swiper-slide"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/partners/brand5.webp" alt="Partner 5"></div>
        <div class="swiper-slide"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/images/partners/brand6.webp" alt="Partner 6"></div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>