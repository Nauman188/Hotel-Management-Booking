<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Register Booking CPT — Dashboard mein dikhega
function hotel_register_booking_cpt() {
    register_post_type( 'booking', array(
        'labels' => array(
            'name'          => __( 'Bookings', 'hotel-adv' ),
            'singular_name' => __( 'Booking', 'hotel-adv' ),
            'all_items'     => __( 'All Bookings', 'hotel-adv' ),
        ),
        'public'      => false,
        'show_ui'     => true,
        'show_in_menu'=> true,
        'menu_icon'   => 'dashicons-calendar-alt',
        'supports'    => array( 'title' ),
        'rewrite'     => false,
    ));
}
add_action( 'init', 'hotel_register_booking_cpt' );

// Booking List Columns — Dashboard mein details dikhao
function hotel_booking_columns( $columns ) {
    return array(
        'cb'             => $columns['cb'],
        'title'          => 'Guest Name',
        'booking_room'   => 'Room',
        'booking_email'  => 'Email',
        'booking_checkin'=> 'Check-In',
        'booking_checkout'=> 'Check-Out',
        'booking_status' => 'Status',
        'date'           => 'Submitted',
    );
}
add_filter( 'manage_booking_posts_columns', 'hotel_booking_columns' );

function hotel_booking_column_data( $column, $post_id ) {
    switch ( $column ) {
        case 'booking_room':
            echo esc_html( get_post_meta( $post_id, 'booking_room', true ) );
            break;
        case 'booking_email':
            echo esc_html( get_post_meta( $post_id, 'guest_email', true ) );
            break;
        case 'booking_checkin':
            echo esc_html( get_post_meta( $post_id, 'check_in', true ) );
            break;
        case 'booking_checkout':
            echo esc_html( get_post_meta( $post_id, 'check_out', true ) );
            break;
        case 'booking_status':
            $status = get_post_meta( $post_id, 'booking_status', true );
            $color  = $status === 'confirmed' ? 'green' : ( $status === 'cancelled' ? 'red' : 'orange' );
            echo '<span style="color:' . $color . '; font-weight:bold; text-transform:capitalize;">' . esc_html( $status ) . '</span>';
            break;
    }
}
add_action( 'manage_booking_posts_custom_column', 'hotel_booking_column_data', 10, 2 );

// Native Booking Handler — Form submit hone par
function hotel_process_booking_form() {
    if ( ! isset( $_POST['submit_booking_request'] ) ) return;

    // Nonce verify
    if ( ! isset( $_POST['hotel_book_nonce'] ) ||
         ! wp_verify_nonce( $_POST['hotel_book_nonce'], 'hotel_book_action' ) ) {
        wp_die( 'Security check failed.' );
    }

    $room_name   = sanitize_text_field( $_POST['room_name']   ?? '' );
    $guest_name  = sanitize_text_field( $_POST['guest_name']  ?? '' );
    $guest_email = sanitize_email(      $_POST['guest_email'] ?? '' );
    $check_in    = sanitize_text_field( $_POST['check_in']    ?? '' );
    $check_out   = sanitize_text_field( $_POST['check_out']   ?? '' );
    $guests      = intval(              $_POST['guests']       ?? 1  );

    // Dashboard mein booking save karo
    $booking_id = wp_insert_post( array(
        'post_type'   => 'booking',
        'post_title'  => $guest_name . ' — ' . $room_name,
        'post_status' => 'publish',
    ));

    if ( $booking_id ) {
        update_post_meta( $booking_id, 'booking_room',   $room_name   );
        update_post_meta( $booking_id, 'guest_name',     $guest_name  );
        update_post_meta( $booking_id, 'guest_email',    $guest_email );
        update_post_meta( $booking_id, 'check_in',       $check_in    );
        update_post_meta( $booking_id, 'check_out',      $check_out   );
        update_post_meta( $booking_id, 'guests_count',   $guests      );
        update_post_meta( $booking_id, 'booking_status', 'pending'    );
    }

    // Admin ko email bhejo
    $to      = get_option( 'admin_email' );
    $subject = 'New Booking — ' . $room_name;
    $body    = "New Booking Details:\n\n";
    $body   .= "Guest Name   : $guest_name\n";
    $body   .= "Email        : $guest_email\n";
    $body   .= "Room         : $room_name\n";
    $body   .= "Check-In     : $check_in\n";
    $body   .= "Check-Out    : $check_out\n";
    $body   .= "Guests       : $guests\n";
    wp_mail( $to, $subject, $body );

    // Success redirect
    wp_redirect( add_query_arg( 'booking', 'success', home_url( '/#booking-form' ) ) );
    exit;
}
add_action( 'admin_post_nopriv_submit_booking_request', 'hotel_process_booking_form' );
add_action( 'admin_post_submit_booking_request',        'hotel_process_booking_form' );