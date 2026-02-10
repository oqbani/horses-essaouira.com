<?php
/*
Template Name: randonnees
*/
get_header();
?>

<main>

    <style>
        /* ============================ HERO SECTION - ESSAOUIRA ==============================*/

        .section-essaouira {
            position: relative;
            width: 100%;
            height: 70vh;
            min-height: 460px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
            border-radius: 0 0 35px 35px;
        }

        .section-img-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .section-img-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.55) contrast(1.1);
        }

        /* Content inside hero */
        .section-img-content {
            position: relative;
            z-index: 2;

            text-align: center;
            color: white;

            max-width: 900px;
            padding: 20px;
        }

        .section-img-content h1 {
            font-size: 3.8rem;
            letter-spacing: 3px;
            margin: 0;
            font-weight: 700;
        }

        .section-img-content h1 span {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            padding: 5px 18px;
            border-radius: 10px;
            backdrop-filter: blur(4px);
        }

        .section-img-content h2 {
            margin-top: 12px;
            font-size: 1.8rem;
            font-weight: 400;
            letter-spacing: 2px;
            opacity: 0.9;
        }

        .section-img-content p {
            margin-top: 15px;
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        /* ============================ RESPONSIVE ==============================*/

        @media (max-width: 768px) {
            .section-essaouira {
                height: 60vh;
                min-height: 370px;
            }

            .section-img-content h1 {
                font-size: 2.6rem;
            }

            .section-img-content h2 {
                font-size: 1.4rem;
            }

            .section-img-content p {
                font-size: 1rem;
            }
        }

        /* Products */
        .products-list {
            max-width: 1300px;
            margin: 60px auto;
            padding: 0 20px;

            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 35px;
        }

        .product-item {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            cursor: pointer;

            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .product-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
        }

        .product-image img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .product-content {
            padding: 20px;
            text-align: center;
        }

        .product-content h1 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .product-content h3 {
            font-size: 1.1rem;
            color: var(--cl-gold, #b19248);
            font-weight: 700;
        }
    </style>
    <div class="section-essaouira">
        <div class="section-img-bg">
            <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/imgs-4.jpeg" alt="Activities in Essaouira">
        </div>

        <div class="section-img-content">
            <h1><span>ESSAOUIRA</span></h1>
            <h2>Activities & Adventures</h2>
            <p>Explore Essaouira through unforgettable activities — horse rides, camel tours, quad biking, surf lessons and more.</p>
        </div>
    </div>


    <!-- randonnees -->
    <div class="">
        <div class="products-list">
            <!-- Les randonnees vont être injectés ici -->
        </div>
    </div>


</main>


<?php get_footer(); ?>