<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Function Hall</title>

    <link rel="stylesheet" href="styles/assentials/style.css">
    <link rel="stylesheet" href="styles/assentials/header.css">

    <?php if($page_name === "Home"):?>
        <link rel="stylesheet" href="styles/home/hero-section.css">
        <link rel="stylesheet" href="styles/home/about-section.css">
        <link rel="stylesheet" href="styles/home/facilities-section.css">
        <link rel="stylesheet" href="styles/home/services-section.css">
        <link rel="stylesheet" href="styles/gallery/gallery-section.css">
        <link rel="stylesheet" href="styles/home/team-section.css">
        <link rel="stylesheet" href="styles/home/testimonials-section.css">
        <link rel="stylesheet" href="styles/home/cta-section.css">
    <?php endif;?>

    <?php if($page_name === "About Us"):?>
        <link rel="stylesheet" href="styles/about/hero-section.css">
        <link rel="stylesheet" href="styles/home/about-section.css">
        <link rel="stylesheet" href="styles/about/mission-section.css">
        <link rel="stylesheet" href="styles/home/team-section.css">
        <link rel="stylesheet" href="styles/home/testimonials-section.css">
    <?php endif;?>

    <?php if($page_name === "Services"):?>
        <link rel="stylesheet" href="styles/about/hero-section.css">
        <link rel="stylesheet" href="styles/home/facilities-section.css">
        <link rel="stylesheet" href="styles/home/services-section.css">
    <?php endif;?>

    <?php if($page_name === "Gallery"):?>
        <link rel="stylesheet" href="styles/about/hero-section.css">
        <link rel="stylesheet" href="styles/gallery/gallery-section.css">
        <link rel="stylesheet" href="styles/gallery/video-gallery-section.css">
    <?php endif;?>

    <?php if($page_name === "Contact Us"):?>
        <link rel="stylesheet" href="styles/about/hero-section.css">
        <link rel="stylesheet" href="styles/contact/contact-section.css">
        <link rel="stylesheet" href="styles/contact/bookings.css">
    <?php endif;?>

    <link rel="stylesheet" href="styles/assentials/footer.css">

    <!-- CDN -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo-container">
                <a href="index">
                    <h1>Function Hall</h1>
                </a>
            </div>
            <nav class="js-nav-items">
                <ul class="navigation-items">
                    <li class="nav-item"><a href="index">Home</a></li>
                    <li class="nav-item"><a href="about">About Us</a></li>
                    <li class="nav-item"><a href="services#">Services</a></li>
                    <li class="nav-item"><a href="gallery">Gallery</a></li>
                    <li class="nav-item"><a href="contact">Book Now</a></li>
                </ul>
            </nav>
            <div class="hamburger js-hamburger">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
    </header>
    <script src="scripts/header.js"></script>