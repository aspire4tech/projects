    <?php
        $page_name = "Gallery";
        include("includes/assentials/header.php");
    ?>

    <main>
        <?php
            // Hero Section
            include("includes/about/hero-section.php");

            // Gallery Section
            include("includes/gallery/gallery-section.php");

            // Video Gallery Section
            include("includes/gallery/video-gallery-section.php");
        ?>
    </main>

    <?php
        // Footer Section
        include("includes/assentials/footer.php");
    ?>

    <script src="scripts/gallery-section.js"></script>
</body>
</html>