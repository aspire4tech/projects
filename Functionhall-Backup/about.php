    <?php
        $page_name = "About Us";
        include("includes/assentials/header.php");
    ?>

    <main>
        <?php
            include("includes/about/hero-section.php");

            // Intro Video Section
            include("includes/home/about-section.php");

            // Mission Section
            include("includes/about/mission-section.php");

            // Team Section
            include("includes/home/team-section.php");

            // Testimonials Section
            include("includes/home/testimonials-section.php");
        ?>
    </main>

    <?php
        // Footer Section
        include("includes/assentials/footer.php");
    ?>

    <script src="scripts/testimonials-section.js"></script>
</body>
</html>