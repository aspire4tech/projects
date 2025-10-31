    <?php
        $page_name = "Home";
        include("includes/assentials/header.php");
    ?>

    <main>
        <?php
            // Hero Section
            include("includes/home/hero-section.php");

            // Intro Video Section
            include("includes/home/about-section.php");

            // Facilities Section
            include("includes/home/facilities-section.php");

            // Services Section
            include("includes/home/services-section.php");

            // Gallery Section
            include("includes/gallery/gallery-section.php");

            // Team Section
            include("includes/home/team-section.php");

            // Testimonials Section
            include("includes/home/testimonials-section.php");

            // CTA Section
            include("includes/home/cta-section.php");
        ?>
    </main>

    <?php
        // Footer Section
        include("includes/assentials/footer.php");
    ?>

    <script src="scripts/hero-section.js"></script>
    <script src="scripts/gallery-section.js"></script>
    <script src="scripts/testimonials-section.js"></script>
</body>
</html>