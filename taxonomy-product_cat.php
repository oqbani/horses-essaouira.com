<?php
get_header();

// Récupération de la catégorie courante
$term = get_queried_object();

if (!$term) {
    echo "<p>Category not found.</p>";
    get_footer();
    exit;
}

// Image de la catégorie
$thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
$cat_img = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : 'default-cat.jpg';
?>

<main class="home mt-5">
    <div class="container category-products">

        <!-- HERO CATEGORY -->
        <div class='category-hero container relative mb-2'>
            <div class='circle'></div>
            <img src='<?php echo esc_url($cat_img); ?>'
                 alt='<?php echo esc_attr($term->name); ?>'
                 class='category-hero-img'>
            <div class='category-hero-overlay'>
                <h1 class='category-title'><?php echo esc_html($term->name); ?></h1>
                <p class='category-desc'><?php echo term_description(); ?></p>
            </div>
        </div>

        <?php
        // Produits de la catégorie
        $args = [
            'post_type' => 'product',
            'posts_per_page' => -1,
            'tax_query' => [[
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $term->term_id,
            ]]
        ];

        $loop = new WP_Query($args);

        if ($loop->have_posts()):
        ?>
            <div class='swiper mySwiper products-container'>
                <div class='swiper-wrapper products d-flex flex-wrap gap-1'>
                    <?php while ($loop->have_posts()): $loop->the_post(); global $product;

                        $price = $product->get_price();
                        $img = wp_get_attachment_url($product->get_image_id());
                        $rating = wc_get_rating_html($product->get_average_rating());
                    ?>

                        <div class='swiper-slide'>

                            <div class='swiper-slide-bg'>
                                <a href="<?php echo get_permalink($product->get_id()); ?>">
                                    <img src='<?php echo esc_url($img ?: "default-image.jpg"); ?>'
                                         alt='<?php echo esc_attr(get_the_title()); ?>'
                                         class='product-click' />
                                </a>
                            </div>

                            <div class='slide-actions'>
                                <button class='btn-icon wishlist-add'
                                        data-id='<?php echo $product->get_id(); ?>'
                                        data-name='<?php echo esc_attr(get_the_title()); ?>'
                                        data-price='<?php echo esc_attr(strip_tags($price)); ?>'
                                        data-img='<?php echo esc_url($img); ?>'>
                                    <i class='fa-regular fa-heart'></i>
                                </button>
                            </div>

                            <div class='swiper-slide-content'>
                                <div class='product-rating'>
                                    <?php echo $rating ?: "<span>(0)</span>"; ?>
                                </div>

                                <h1>
                                    <a class='product-click'
                                       href="<?php echo get_permalink($product->get_id()); ?>">
                                        <?php echo get_the_title(); ?>
                                    </a>
                                </h1>

                                <div class='cancellation'>
                                    <div><i class='fa-solid fa-check'></i> Free Cancellation</div>
                                    <div><i class='fa-solid fa-check'></i> Transport included</div>
                                </div>

                                <div class='footer-product'>
                                    <h3><?php echo $price; ?>€</h3>
                                    <button class='btn-icon addcart'
                                            data-id='<?php echo $product->get_id(); ?>'
                                            data-name='<?php echo esc_attr(get_the_title()); ?>'
                                            data-price='<?php echo esc_attr(strip_tags($price)); ?>'
                                            data-image='<?php echo esc_url($img); ?>'>
                                        <i class='fa-solid fa-cart-shopping'></i>
                                    </button>
                                </div>

                            </div>
                        </div>

                    <?php endwhile; ?>
                </div>
            </div>

        <?php else: ?>
            <p>No products found in this category.</p>
        <?php endif; wp_reset_postdata(); ?>

    </div>
</main>

<?php get_footer(); ?>
