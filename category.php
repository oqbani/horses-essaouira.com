<?php
/* Template Name: Category */
get_header();
?>

<style>
/* HERO CATEGORY */
.category-hero {
    position: relative;
    width: 100%;
    min-height: 27rem;
    border-radius: 1rem;
    overflow: hidden;
    background-color: var(--cl-navy);
}

.category-hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
    top: 0;
    left: 0;
    filter: brightness(0.7);
}

.category-hero-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 2rem;
    color: #fff;
    text-align: center;
    z-index: 10;
}

.category-hero-overlay h1 {
    font-size: 3rem;
    font-weight: 700;
    text-shadow: 0 0 10px rgba(0,0,0,0.5);
    margin-bottom: 1rem;
}

.category-hero-overlay p {
    font-size: 1.2rem;
    max-width: 45rem;
    line-height: 1.4;
}

/* PRODUCTS GRID FIXED */
.products-container {
    margin-top: 3rem;
    display: flex;
    flex-wrap: wrap;
    gap: 2rem;
    justify-content: center;
}

.swiper-slide {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    width: 300px;
    flex-shrink: 0;
    /* used previously for Swiper but now fixed */
    text-align: center;
}

.swiper-slide-bg img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.swiper-slide-content h1 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
}

.footer-product h3 {
    color: var(--cl-navy);
    font-weight: bold;
    margin-top: 0.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .category-hero {
        height: 18rem;
    }

    .category-hero-overlay h1 {
        font-size: 2rem;
    }

    .category-hero-overlay p {
        font-size: 1rem;
    }

    .swiper-slide {
        width: 80%;
    }
}
</style>

<main class="home">
    <div class="container category-products">

        <?php
        $cat_name = isset($_GET['cat']) ? sanitize_text_field($_GET['cat']) : '';

        if ($cat_name) {
            $term = get_term_by('slug', $cat_name, 'product_cat');

            if ($term && !is_wp_error($term)) {
                $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                $cat_img = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : 'default-cat.jpg';
        ?>

        <!-- HERO CATEGORY -->
        <div class="category-hero">
            <!-- <img src="<?php echo esc_url($cat_img); ?>" alt="<?php echo esc_attr($term->name); ?>" class="category-hero-img"> -->
            <div class="category-hero-overlay pt-[90px]">
                <h1><?php echo esc_html($term->name); ?></h1>
                <p><?php echo term_description($term->term_id, 'product_cat'); ?></p>
            </div>
        </div>

        <?php
                // Query products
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

                if ($loop->have_posts()) {
                    echo '<div class="products-container mb-5">';
                    while ($loop->have_posts()) {
                        $loop->the_post();
                        global $product;
                        $price = $product->get_sale_price() ?: $product->get_regular_price();
                        $img   = wp_get_attachment_url($product->get_image_id()) ?: wc_placeholder_img_src();
        ?>

        <div class="swiper-slide">
            <div class="swiper-slide-bg">
                <a href="<?php the_permalink(); ?>">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>">
                </a>
            </div>
            <div class="swiper-slide-content p-2">
                <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                <div class="footer-product">
                    <h3><?php echo esc_html($price); ?>$</h3>
                </div>
            </div>
        </div>

        <?php
                    }
                    echo '</div>'; // close products-container
                } else {
                    echo "<p>No products found in this category.</p>";
                }
                wp_reset_postdata();
            } else {
                echo "<p>Invalid category.</p>";
            }
        } else {
            echo "<p>No category selected.</p>";
        }
        ?>

    </div>
</main>

<?php get_footer(); ?>
