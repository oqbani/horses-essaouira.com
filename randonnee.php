<?php
/*
Template Name: product-details
*/
get_header();

// Get current product
global $post;
if (!$post || $post->post_type !== 'product') {
  echo "<p>Activity not found.</p>";
  get_footer();
  exit;
}

$product = wc_get_product($post->ID);
if (!$product) {
  echo "<p>Activity not found.</p>";
  get_footer();
  exit;
}

$images = $product->get_gallery_image_ids();
$main_image_url = wp_get_attachment_url($product->get_image_id());
?>

<main>
  <div class="">
    <div class="activity-top">
      <div class="container">
        <h1>
          <?php echo $product->get_name(); ?>
        </h1>

        <ul>
          <li>
            <a href="<?= site_url(); ?>">Home</a>
          </li>
          <li>></li>
          <li>
            <?php echo $product->get_name(); ?>
          </li>
        </ul>
      </div>
    </div>
    <div class="activity-details container">
      <div class="product-details details-page" style="display:flex !important;">
        <div class="details-content-container">

          <!-- Partie images -->
          <div class="image-thumbs">
            <img id="details-image" src="<?php echo $main_image_url; ?>" alt="<?php echo $product->get_name(); ?>" class="details-main-image">
          </div>

          <!-- Partie contenus -->
          <div class="details-content">
            <div class="circle"></div>
            <div class="product-details-top">
              <div style="display: flex; justify-content: space-between;" class="mb-3">
                <div class="product-rating">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <div class="details-price" style="justify-content: center;">
                  <span id="details-price"><?php echo wc_price($product->get_price()); ?></span>
                </div>
              </div>
            </div>
            <h2 id="details-title" class="mb-3"><?php echo $product->get_name(); ?></h2>

            <div class="activity-details-form">

              <!-- Formulaire -->
              <form id="reservationForm" class="reservationForm"
                data-product-id="<?php echo $product->get_id(); ?>"
                data-base-price="<?php echo $product->get_price(); ?>"
                data-product-name="<?php echo esc_attr($product->get_name()); ?>"
                data-site-url="<?php echo get_site_url(); ?>">


                <div class="form-input">
                  <label for="fullname">Full Name:</label>
                  <input type="text" id="fullname" placeholder="Mohammed oqbani" required>
                </div>

                <div class="form-input">
                  <label for="phone">Phone:</label>
                  <input type="text" id="phone" placeholder="+212762430957" required>
                </div>

                <div class="form-input">
                  <label for="num_people">Number of People:</label>
                  <input type="number" id="num_people" min="1" value="1" required>
                </div>

                <div class="form-input">
                  <label for="activity_date">Date:</label>
                  <input type="date" id="activity_date" required>
                </div>
                <div style="width: 100%; height: auto;display: flex; justify-content: space-between;align-items: center;">

                  <p class="fw-bold text-xl">Total: <span id="totalPrice"></span></p>
                  <button type="submit" id="submitBtn" class="btn-icon">
                    ORDER
                  </button>
                </div>
              </form>
            </div>


          </div>
        </div>
      </div>


      <div id="reservation-popup" class="reservation-popup">
        <div class="popup-content">
          <h2>Reservation Confirmed</h2>
          <p>We received your request. We will contact you soon.</p>
          <button id="close-popup">Close</button>
        </div>
      </div>
    </div>
    <div class="description">
      <div class="container">

        <h1 class="text-6xl mb-5">DESCRIPTION</h1>
        <p><?= $product->get_description() ?></p>
      </div>
    </div>

  </div>
</main>

<?php get_footer(); ?>