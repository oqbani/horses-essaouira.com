<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Horses Essaouira | Ride the Essaouira Spirit</title>

    <link rel="stylesheet" href="<?= get_stylesheet_uri(); ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Flowbite CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.css" />

    <!-- Flowbite JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>


    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <?php wp_head(); ?>
</head>

<script>
    const template_directory_uri = "<?php echo get_template_directory_uri(); ?>";
</script>

<body>




    <header class="fixed-top">

        <div class="head">
            <div class="container">
                <div class="head-contact">
                    <li class="text-center"><i class="fas fa-leaf"></i> We ride with purpose and passion !</li>
                </div>
            </div>
        </div>
        <nav class="navbar">
            <div class="container d-flex align-items-center justify-content-between">

                <div class="navbar-left d-flex align-items-center">
                    <button class="navbar-toggler border-0 shadow-none me-3 text-white" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                        aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header">
                            <button type="button" class="btn-close border-0 shadow-none" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav justify-content-start flex-grow-1">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="<?= site_url(); ?>">HOME</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?= site_url('/essaouira-activities-horse-riding-camel-tours-quad/?cat=horse%20riding%20Essaouira'); ?>">HORSE RIDE</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?= site_url('/essaouira-activities-horse-riding-camel-tours-quad/?cat=Surf %26amp%3B Watersports'); ?>">SURF & KITESURF</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?= site_url('/essaouira-activities-best-adventures-outdoor-tours/'); ?>">ACTIVITIES</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="navbar-logo text-center">
                    <a class="navbar-brand m-0" href="<?= site_url(); ?>">
                        <!-- <img class="logo" src="<?= get_template_directory_uri(); ?>/public/logo.png" alt="Horses essaouira"> -->
                        Horses Essaouira
                    </a>
                </div>

                <div class="navbar-right d-flex align-items-center gap-1">
                    <a href="https://www.instagram.com/azul_marruecos/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/+212762430957" target="_blank">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>

            </div>
        </nav>

        <style>
        </style>


    </header>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/script.js"></script>




    <!-- AOS JS LIBRARIES -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            AOS.init({
                duration: 1000,
                once: false,
            });
        });
    </script>