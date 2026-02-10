const templateDir =
  typeof template_directory_uri !== "undefined" ? template_directory_uri : "";

/** ================= NAVBAR SCROLL ================= **/

document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".navbar");

  if (navbar) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    });
  }
});

/** ================= HERO ================= **/
document.addEventListener("DOMContentLoaded", function () {
  const activities = [
    {
      title: "Horseback Ride in Essaouira",
      slogan:
        "Breathe the Ocean Breeze – Ride noble horses along Essaouira’s stunning beaches, forests, and dunes with Horses Essaouira.",
      img: "/public/bgs/bg-2.jpeg",
    },
    {
      title: "Sunset Rides by the Atlantic",
      slogan:
        "Golden Hour on Horseback – Experience magical sunsets over the ocean on a relaxed ride guided by local horsemen.",
      img: "/public/bgs/bg-3.jpeg",
    },
    {
      title: "Multi-Day Horse Treks",
      slogan:
        "Adventure Beyond the Coast – Discover Berber villages, dunes, and wild landscapes on 2 to 6-day treks with Horses Essaouira.",
      img: "/public/bgs/bg-4.jpeg",
    },
    {
      title: "Family & Beginner-Friendly Rides",
      slogan:
        "Safe & Scenic – Gentle horse rides tailored for all ages, guided by the experienced team at Horses Essaouira Essaouira.",
      img: "/public/bgs/bg-5.jpeg",
    },
  ];

  const swiperWrapper = document.querySelector(".swiper-hero");

  activities.forEach((act) => {
    const slide = document.createElement("div");
    slide.classList.add("swiper-slide");
    slide.innerHTML = `
      <div class="swiper-slide-bg">
       <img src="${templateDir}${act.img}" alt="${act.title}" />
      </div>
      <div class="swiper-slide-content">
        <div>
          <span>We ride with purpose and passion !</span>
          <h1>${act.title}</h1>
          <li>${act.slogan}</li>
        </div>
      </div>
      `;
    swiperWrapper.appendChild(slide);
  });

  new Swiper(".mySwiper", {
    loop: true,
    slidesPerView: 1,
    autoplay: {
      delay: 7000,
      disableOnInteraction: false,
    },
    effect: "fade",
    fadeEffect: { crossFade: true },
  });
});

// /** ================= CATEGORIES ================= **/


document.addEventListener("DOMContentLoaded", () => {
  const categorySlider = document.getElementById("categorySlider");

  fetch(
    "http://localhost/horsesessaouira/wp-json/custom/v1/categories-products"
  )
    .then((res) => res.json())
    .then((categories) => {
      categories
        .filter((category) => {
          const name = category.name?.trim().toLowerCase();
          return name && name !== "non classé";
        })
        .forEach((category) => {
          const slide = document.createElement("div");
          slide.classList.add("swiper-slide");

          const card = document.createElement("div");
          card.classList.add("category-card");
          card.style.cursor = "pointer";

          // ⭐⭐⭐ Redirection WooCommerce correct
          card.addEventListener("click", () => {
            // window.location.href =
            //   "http://localhost/horsesessaouira/product-category/" + category.slug;
            window.location.href =
              "http://localhost/horsesessaouira/essaouira-activities-horse-riding-camel-tours-quad/?cat=" +
              encodeURIComponent(category.name);
          });

          // Image
          if (category.image) {
            const img = document.createElement("img");
            img.src = category.image;
            img.alt = category.name || "Category";
            img.classList.add("category-img");
            card.appendChild(img);
          }

          // Title
          const title = document.createElement("h3");
          title.classList.add("category-title");
          title.textContent = category.name;

          // card.appendChild(category.image);
          card.appendChild(title);
          slide.appendChild(card);
          categorySlider.appendChild(slide);
        });

      new Swiper(".category-swiper", {
        slidesPerView: "auto",
        spaceBetween: 30,
        loop: true,
        autoplay: { delay: 3000 },
        centeredSlides: true,
        centeredSlidesBounds: true,
        grabCursor: true,
      });
    })
    .catch((err) => console.error("Error loading categories:", err));
});


// PRODUCTS
document.addEventListener("DOMContentLoaded", async function () {
  const swiperproducts = document.querySelector(".products .swiper-wrapper");
  const siteUrl = "http://localhost/horsesessaouira";
  const endpoint = "/wp-json/custom-wc/v1/products?per_page=20";

  try {
    const response = await fetch(`${siteUrl}${endpoint}`, {
      method: "GET",
      headers: { "Content-Type": "application/json" },
    });

    if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
    const products = await response.json();

    if (!Array.isArray(products)) {
      console.error("Unexpected API response:", products);
      return;
    }

    swiperproducts.innerHTML = "";

    products.reverse().forEach((product) => {
      const slide = document.createElement("div");
      slide.classList.add("swiper-slide");

      slide.innerHTML = `
        <div class="swiper-slide-bg">
          <img src="${product.images[0]?.src || "default-image.jpg"}" alt="${
        product.name
      }">
        </div>
        <div class="swiper-slide-content">
          <h1>${product.name}</h1>
          <h3>${product.price}$</h3>
        </div>
      `;

      // ✅ Click-safe handling
      let startX = 0,
        moved = false;
      slide.addEventListener("pointerdown", (e) => {
        startX = e.clientX;
        moved = false;
      });
      slide.addEventListener("pointermove", (e) => {
        if (Math.abs(e.clientX - startX) > 5) moved = true;
      });
      slide.addEventListener("pointerup", () => {
        if (!moved) {
          if (product.slug) {
            window.location.href = `${siteUrl}/product/${product.slug}`;
          } else {
            console.error("Missing slug for product:", product);
          }
        }
      });

      swiperproducts.appendChild(slide);
    });

    // Initialize Swiper
    new Swiper(".mySwiper-products", {
      loop: true,
      slidesPerView: "auto",
      autoplay: { delay: 5000 },
      spaceBetween: 10,
      centeredSlides: true,
      grabCursor: true,
      preventClicks: false,
      preventClicksPropagation: false,
    });
  } catch (error) {
    console.error("Error fetching WooCommerce products:", error);
  }
});



// PRODUCTS PAGE
document.addEventListener("DOMContentLoaded", async function () {
  const productsList = document.querySelector(".products-list");

  const siteUrl = "http://localhost/horsesessaouira/";
  const endpoint = "wp-json/custom-wc/v1/products";
  const consumerKey = "ck_598fd9b7a57c773f050e0db1ae1acdb10113dedd";
  const consumerSecret = "cs_4af2c60a76b5ce6480acc8c02547dbce6b9c1814";

  try {
    const response = await fetch(`${siteUrl}${endpoint}`, {
      method: "GET",
      headers: {
        Authorization: "Basic " + btoa(`${consumerKey}:${consumerSecret}`),
        "Content-Type": "application/json",
      },
    });

    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }

    const products = await response.json();
    if (!Array.isArray(products)) {
      console.error("Unexpected API response:", products);
      return;
    }

    products.reverse();
    productsList.innerHTML = "";

    products.forEach((product) => {
      const productItem = document.createElement("article");
      productItem.classList.add("product-item");

      productItem.innerHTML = `
        <div class="product-image">
            <img src="${product.images[0]?.src || "default-image.jpg"}" alt="${product.name}">
        </div>
        <div class="product-content">
            <h1>${product.name}</h1>
            <h3>${product.price}€</h3>
        </div>
      `;

      // 🔥 FULL CARD CLICK
      productItem.addEventListener("click", () => {
        window.location.href =
          `${siteUrl}/product/${product.slug}`;
      });

      productsList.appendChild(productItem);
    });
  } catch (error) {
    console.error("Error fetching WooCommerce products:", error);
  }
});

// ACTIVTY DETAILS
document.addEventListener("DOMContentLoaded", () => {
  /* ✅ Price Total */
  const priceBase = parseFloat(
    document.querySelector("#reservationForm").dataset.basePrice
  );
  const numPeopleInput = document.getElementById("num_people");
  const totalPriceSpan = document.getElementById("totalPrice");

  function updateTotal() {
    const qty = parseInt(numPeopleInput.value) || 1;
    totalPriceSpan.innerText = priceBase * qty + " $";
  }
  numPeopleInput.addEventListener("input", updateTotal);
  updateTotal();

  /* ✅ WhatsApp + Create WooCommerce Order */
  const form = document.getElementById("reservationForm");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const fullName = document.getElementById("fullname").value;
    const phone = document.getElementById("phone").value;
    const numPeople = document.getElementById("num_people").value;
    const date = document.getElementById("activity_date").value;
    const product_id = form.dataset.productId;
    const siteURL = form.dataset.siteUrl;

    // ✅ Get activity name (add data-activity-title="..." on your form)
    const activityTitle = form.dataset.activityTitle || "Activity";

    const message = `📌 *New Reservation* 
🏷 Activity: ${activityTitle}
👤 Name: ${fullName}
📞 Phone: ${phone}
👥 People: ${numPeople}
📅 Date: ${date}
💰 Total: ${priceBase * numPeople} $`;

    window.open(
      `https://wa.me/212762430957?text=${encodeURIComponent(message)}`,
      "_blank"
    );

    // ✅ Create Order in WordPress Dashboard
    await fetch(`${siteURL}/wp-json/custom-wc/v1/orders`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        billing: {
          first_name: fullName,
          phone: phone,
          email: phone + "@noemail.com",
        },
        line_items: [
          {
            product_id: parseInt(product_id),
            quantity: parseInt(numPeople),
            name: activityTitle, // optional: WooCommerce allows custom line item name
          },
        ],
      }),
    });

    // ✅ Show popup
    document.getElementById("reservation-popup").style.display = "flex";

    document.getElementById("close-popup").addEventListener("click", () => {
      document.getElementById("reservation-popup").style.display = "none";
    });
    window.addEventListener("click", (e) => {
      const popup = document.getElementById("reservation-popup");
      if (e.target === popup) {
        popup.style.display = "none";
      }
    });
  });
});
