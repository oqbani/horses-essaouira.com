<?php
// ✅ Sécurité de base
if (!defined('ABSPATH')) {
    exit;
}

// ✅ Configuration du thème
function mytheme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'mytheme'),
        'footer-menu' => __('Footer Menu', 'mytheme'),
    ));
}
add_action('after_setup_theme', 'mytheme_setup');

// ✅ Chargement des fichiers CSS/JS
function mytheme_enqueue_assets()
{
    wp_enqueue_style('theme-style', get_stylesheet_uri());
    wp_enqueue_script('theme-script', get_template_directory_uri() . '/js/script.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_assets');


// PRODUCTS
if (!function_exists('wc_get_products')) {
    return new WP_Error('woocommerce_missing', 'WooCommerce n\'est pas actif', ['status' => 404]);
}


function custom_woocommerce_products( WP_REST_Request $request )
{
    $per_page = $request->get_param('per_page') ?: -1; // -1 = no limit

    $args = array(
        'post_status' => 'publish',
        'orderby'     => 'date',
        'order'       => 'DESC',
        'limit'       => $per_page,  // ✅ IMPORTANT FIX
    );

    $products = wc_get_products($args);
    $product_list = [];

    foreach ($products as $product) {
        $product_list[] = [
            'id'          => $product->get_id(),
            'name'        => $product->get_name(),
            'slug'        => $product->get_slug(), // ✅ ADD THIS LINE
            'price'       => $product->get_price(),
            'currency'    => get_woocommerce_currency(),
            'description' => $product->get_description(),
            'images'      => array_merge(
                [['src' => wp_get_attachment_url($product->get_image_id())]],
                array_map(function ($image_id) {
                    return ['src' => wp_get_attachment_url($image_id)];
                }, $product->get_gallery_image_ids())
            ),
        ];
    }

    return rest_ensure_response($product_list);
}

// Register custom API endpoint
function register_custom_woocommerce_api()
{
    register_rest_route('custom-wc/v1', '/products', [ // ✅ Fix namespace
        'methods'  => 'GET',
        'callback' => 'custom_woocommerce_products',
        'permission_callback' => '__return_true',
    ]);
}

add_action('rest_api_init', 'register_custom_woocommerce_api');


// Allow CORS
add_action('rest_api_init', function () {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function ($value) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        header('Access-Control-Allow-Credentials: true');
        return $value;
    });
});



// CATEGORIES

add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/categories-products', [
        'methods' => 'GET',
        'callback' => function () {
            $terms = get_terms([
                'taxonomy' => 'product_cat',
                'hide_empty' => false,
            ]);

            $results = [];

            foreach ($terms as $term) {
                $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                $image = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : wc_placeholder_img_src();

                $products_query = new WP_Query([
                    'post_type' => 'product',
                    // 'posts_per_page' => -1,
                    'tax_query' => [
                        [
                            'taxonomy' => 'product_cat',
                            'field' => 'term_id',
                            'terms' => $term->term_id,
                        ],
                    ],
                ]);

                $products = [];

                while ($products_query->have_posts()) {
                    $products_query->the_post();
                    $product_id = get_the_ID();
                    $product = wc_get_product($product_id);

                    $image_id = $product->get_image_id();
                    $image_url = $image_id ? wp_get_attachment_url($image_id) : get_the_post_thumbnail_url($product_id, 'full');
                    $image_url = $image_url ?: wc_placeholder_img_src();

                    $products[] = [
                        'id' => $product_id,
                        'name' => get_the_title(),
                        'url' => get_permalink(),
                        'image' => $image_url,
                        'slug'        => $term->slug,
                        'price' => $product ? $product->get_sale_price() : '',
                    ];
                }

                wp_reset_postdata();
                $results[] = [
                    'name'        => $term->name,
                    'slug'        => $term->slug,   // ✅ add slug
                    'description' => $term->description,
                    'image'       => $image,
                    'products'    => $products,
                ];
            }

            return $results;
        },
        'permission_callback' => '__return_true',
    ]);
});
















































add_filter('template_include', 'custom_product_template');
function custom_product_template($template) {
    if (is_singular('product')) {
        $custom_template = get_template_directory() . '/randonnee.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template;
}








// 3️⃣ Create reservation table
function create_reservation_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'reservations'; // Custom table name
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id INT NOT NULL AUTO_INCREMENT,
        fullname VARCHAR(255) NOT NULL,
        phone VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        activity_date DATE NOT NULL,
        activity_time VARCHAR(50) NOT NULL,
        activity_type VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_switch_theme', 'create_reservation_table');


// 5️⃣ Function to display the reservations page
function display_reservations_page()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'reservations'; // The table where reservations are stored

    // Fetch all reservations from the database
    $reservations = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");

    // Check if there are any reservations
    if (empty($reservations)) {
        echo "<p>No reservations found.</p>";
        return;
    }

    // Display the reservations in a table
    echo '<div class="wrap">';
    echo '<h1>Activity Reservations</h1>';
    echo '<table class="widefat">';
    echo '<thead><tr>';
    echo '<th>#</th><th>Full Name</th><th>Phone</th><th>Email</th><th>Activity</th><th>Date</th><th>Time</th><th>Created At</th>';
    echo '</tr></thead><tbody>';

    foreach ($reservations as $reservation) {
        echo '<tr>';
        echo '<td>' . $reservation->id . '</td>';
        echo '<td>' . esc_html($reservation->fullname) . '</td>';
        echo '<td>' . esc_html($reservation->phone) . '</td>';
        echo '<td>' . esc_html($reservation->email) . '</td>';
        echo '<td>' . esc_html($reservation->activity_type) . '</td>';
        echo '<td>' . esc_html($reservation->activity_date) . '</td>';
        echo '<td>' . esc_html($reservation->activity_time) . '</td>';
        echo '<td>' . esc_html($reservation->created_at) . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
    echo '</div>';
}

add_action('rest_api_init', function () {
    register_rest_route('custom-wc/v1', '/orders', array(
        'methods'  => 'POST',
        'callback' => 'custom_wc_create_order',
        'permission_callback' => '__return_true',
    ));
});

function custom_wc_create_order(WP_REST_Request $request)
{
    // Vérifier si WooCommerce est actif
    if (!class_exists('WC_Order')) {
        return new WP_Error('woocommerce_inactive', 'WooCommerce is not active', array('status' => 500));
    }

    $params = $request->get_json_params();

    if (empty($params['billing']) || empty($params['line_items'])) {
        return new WP_Error('missing_fields', 'Missing required fields', array('status' => 400));
    }

    // Créer la commande WooCommerce
    $order = wc_create_order();

    // Ajouter les informations de facturation
    $order->set_billing_first_name($params['billing']['first_name']);
    $order->set_billing_email($params['billing']['email']);
    $order->set_billing_phone($params['billing']['phone']);

    // Ajouter les articles à la commande
    foreach ($params['line_items'] as $item) {
        $product = wc_get_product($item['product_id']);
        if ($product) {
            $order->add_product($product, $item['quantity']);
        }
    }

    // Définir le statut et le mode de paiement
    $order->set_payment_method('no_payment');
    $order->set_payment_method_title('No Payment');
    $order->set_status('pending');

    // Enregistrer la commande
    $order->save();

    return rest_ensure_response([
        'order_id' => $order->get_id(),
        'status'   => 'success',
        'message'  => 'Order created successfully',
    ]);
}




















// function horse_essaouira_enqueue_scripts()
// {
//     wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
//     wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), null, true);

//     wp_enqueue_style('fontawesome-css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
//     wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
//     wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);

//     wp_enqueue_style('theme-style', get_stylesheet_uri());
//     wp_enqueue_script('horse-script', get_template_directory_uri() . '/js/script.js', array(), null, true);
// }
// add_action('wp_enqueue_scripts', 'horse_essaouira_enqueue_scripts');
