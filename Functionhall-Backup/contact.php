    <?php
        $page_name = "Contact Us";
        include("includes/assentials/header.php");
    ?>

    <main>
        <?php
            // Contact Hero Section
            include("includes/about/hero-section.php");

            // Contact Form Section
            include("includes/contact/contact-form.php");

            // Booking Calendar Section
            include("includes/contact/bookings.php");
        ?>
    </main>

    <?php
        // Footer Section
        include("includes/assentials/footer.php");
    ?>
</body>
</html>