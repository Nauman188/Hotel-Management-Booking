<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Register CPT
function hotel_register_rooms_cpt() {
    register_post_type( 'rooms', array(
        'labels' => array(
            'name'          => __( 'Rooms Management', 'hotel-adv' ),
            'singular_name' => __( 'Room', 'hotel-adv' )
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-admin-home',
        'supports'    => array( 'title', 'editor', 'thumbnail' ),
        'rewrite'     => array( 'slug' => 'rooms' ),
    ));
}
add_action( 'init', 'hotel_register_rooms_cpt' );

// Add Meta Boxes for Room Specifications
function hotel_add_room_meta_boxes() {
    add_meta_box( 'room_details', 'Room Specifications (Custom Fields)', 'hotel_room_meta_box_callback', 'rooms', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'hotel_add_room_meta_boxes' );

function hotel_room_meta_box_callback( $post ) {
    wp_nonce_field( 'save_room_meta', 'room_meta_nonce' );
    
    // Retrieve existing values
    $price       = get_post_meta( $post->ID, '_room_price', true );
    $room_type   = get_post_meta( $post->ID, '_room_type', true );
    $attach_bath = get_post_meta( $post->ID, '_room_bath', true );
    $kitchen     = get_post_meta( $post->ID, '_room_kitchen', true );
    ?>
    <p>
        <label style="width:150px; display:inline-block;"><strong>Room Price ($ / Night):</strong></label>
        <input type="number" name="room_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" required />
    </p>
    <p>
        <label style="width:150px; display:inline-block;"><strong>Room Variation Type:</strong></label>
        <select name="room_type" style="width: 250px;">
            <option value="single" <?php selected( $room_type, 'single' ); ?>>Single Bed Room</option>
            <option value="double" <?php selected( $room_type, 'double' ); ?>>Double Bed Room</option>
            <option value="family" <?php selected( $room_type, 'family' ); ?>>Family Bed Room</option>
        </select>
    </p>
    <p>
        <label style="width:150px; display:inline-block;"><strong>Amenities:</strong></label>
        <input type="checkbox" name="room_bath" value="yes" <?php checked( $attach_bath, 'yes' ); ?> /> Attached Bathroom &nbsp;&nbsp;
        <input type="checkbox" name="room_kitchen" value="yes" <?php checked( $kitchen, 'yes' ); ?> /> Kitchen Included
    </p>
    <?php
}

// Save Meta Box Data
function hotel_save_room_meta( $post_id ) {
    if ( ! isset( $_POST['room_meta_nonce'] ) || ! wp_verify_nonce( $_POST['room_meta_nonce'], 'save_room_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    update_post_meta( $post_id, '_room_price', sanitize_text_field( $_POST['room_price'] ) );
    update_post_meta( $post_id, '_room_type', sanitize_text_field( $_POST['room_type'] ) );
    update_post_meta( $post_id, '_room_bath', isset( $_POST['room_bath'] ) ? 'yes' : 'no' );
    update_post_meta( $post_id, '_room_kitchen', isset( $_POST['room_kitchen'] ) ? 'yes' : 'no' );
}
add_action( 'save_post', 'hotel_save_room_meta' );