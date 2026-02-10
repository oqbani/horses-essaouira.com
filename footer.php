<style>
    .footer {
        position: relative;
        overflow: hidden;
        color: var(--cl-white);
        height: 20rem !important;
        z-index: 1000;
    }


    .footer::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('<?php echo get_template_directory_uri(); ?>/public/bgs/bg-3.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        filter: brightness(60%);
        z-index: 0;
    }

    .footer>* {
        position: relative;
        z-index: 1;
    }

    @media (max-width: 768px) {
        .footer {

            min-height: 40rem !important;
        }
    }
</style>


<footer class="footer">
    <div class="container">
        <ul class="footer-careau">
            <a class="navbar-brand" href="#">
                Horses Essaouira
            </a>
            <li>Ride with the wind, follow the ocean, and feel the soul of Essaouira beneath your hooves.</li>
            <div class="footer-media">
                <a href="https://www.instagram.com/azul_marruecos/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://wa.me/+212762430957" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </ul>
        <ul>
            <div class="footer-top-content">
                <h1>USEFULL LINKS</h1>
            </div>
            <li><a href="<?= site_url('/'); ?>">HOME</a></li>
            <li><a href="<?= site_url('/essaouira-activities-horse-riding-camel-tours-quad/?cat=horse%20riding%20Essaouira'); ?>">HORSE RIDE</a></li>
            <li><a href="<?= site_url('/essaouira-activities-horse-riding-camel-tours-quad/?cat=Surf %26amp%3B Watersports'); ?>">SURF & KITESURF</a></li>
            <li><a href="<?= site_url('/essaouira-activities-best-adventures-outdoor-tours/'); ?>">ESSAOUIRA ACTIVITIES</a></li>
        </ul>
        <ul>
            <div class="footer-top-content">
                <h1>CONTACT US</h1>
            </div>
            <li>
                <i class="fa-solid fa-phone"></i>
                <a href="https://wa.me/+212762430957" target="_blank">
                    +212762430957
                </a>
            </li>
            <li>
                <i class="fa-solid fa-envelope"></i>
                <a href="mailto:horsesessaouira@gmail.com">
                    horsesessaouira@gmail.com
                </a>
            </li>
            <li>
                <i class="fa-solid fa-location-dot"></i>
                45 Av. Mohammed V, Essaouira 40000
            </li>

            <div class="oqbani mt-3">
                <li>
                    Website developed by:
                    <i class="fa-brands fa-instagram"></i>
                    <a style="text-decoration: underline;" target="_blank" href="https://www.instagram.com/oq_web/">oq_web</a>
                </li>
            </div>
        </ul>

    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>