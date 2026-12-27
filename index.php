<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>5 Star Turf - Book Your Turf</title>

    <style>

        :root {
            --green: #1e8e3e;
            --green-dark: #146c2e;
            --green-light: #e8f7ee;
            --dark: #1a2e1f;
            --gray: #667085;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--dark);
            line-height: 1.6;
            background: #fff;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            background: #fff;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1150px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--green-dark);
        }

        .nav-links {
            display: flex;
            gap: 28px;
        }

        .nav-links a {
            font-weight: 600;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--green-dark);
            border-bottom-color: var(--green);
        }

        /* =========================
           BUTTON
        ========================= */

        .btn {
            display: inline-block;
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.2s;
        }

        .btn-primary {
            background: var(--green);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--green-dark);
        }

        .btn-lg {
            padding: 14px 30px;
            font-size: 16px;
        }

        /* =========================
           HERO SECTION
        ========================= */

        .hero {
            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.45),
                    rgba(0, 0, 0, 0.45)
                ),
                url("images/slider.jpeg");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            min-height: 480px;
            color: #fff;
            padding: 120px 20px;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero h1 {
            font-size: 46px;
            margin-bottom: 14px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
        }

        .hero p {
            font-size: 19px;
            margin-bottom: 28px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
        }

        /* =========================
           FEATURES SECTION
        ========================= */

        .features {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;

            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            height: 220px;
            background-size: cover;
            background-position: center;
            padding: 28px;
            border-radius: 12px;
            text-align: center;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            color: #fff;
            overflow: hidden;
        }

        .feature-card h3 {
            margin-bottom: 10px;
            color: #fff;
            font-size: 22px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        }

        .feature-card p {
            color: #fff;
            font-size: 15px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
        }

        /* =========================
           SECTION TITLE
        ========================= */

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 32px;
            color: var(--green-dark);
        }

        .section-title p {
            color: var(--gray);
            margin-top: 8px;
        }

        /* =========================
           ABOUT SECTION
        ========================= */

        .about-section {
            max-width: 1100px;
            margin: 80px auto;
            padding: 0 20px;

            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .about-content h2 {
            font-size: 32px;
            margin-bottom: 15px;
            color: var(--green-dark);
        }

        .about-content p {
            color: var(--gray);
            font-size: 16px;
            margin-bottom: 18px;
        }

        /* =========================
           WHY CHOOSE US
        ========================= */

        .why-section {
            background: var(--green-light);
            padding: 70px 20px;
            margin-top: 70px;
        }

        .why-container {
            max-width: 1100px;
            margin: auto;

            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .why-card {
            background: #fff;
            padding: 30px 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .why-icon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .why-card h3 {
            margin-bottom: 8px;
            color: var(--dark);
        }

        .why-card p {
            color: var(--gray);
            font-size: 14px;
        }

        /* =========================
           FACILITIES
        ========================= */

        .facilities-section {
            max-width: 1100px;
            margin: 80px auto;
            padding: 0 20px;
        }

        .facilities {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .facility {
            padding: 25px;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
            text-align: center;
        }

        .facility h3 {
            margin-bottom: 8px;
            color: var(--green-dark);
        }

        .facility p {
            color: var(--gray);
            font-size: 14px;
        }

        /* =========================
           HOW IT WORKS
        ========================= */

        .steps-section {
            background: #f8faf9;
            padding: 70px 20px;
        }

        .steps-container {
            max-width: 1100px;
            margin: auto;

            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step {
            text-align: center;
            padding: 25px;
        }

        .step-number {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: var(--green);
            color: #fff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
            font-weight: 700;
        }

        .step h3 {
            margin-bottom: 8px;
        }

        .step p {
            color: var(--gray);
        }

        /* =========================
           CTA SECTION
        ========================= */

        .cta-section {
            max-width: 1100px;
            margin: 70px auto;
            padding: 60px 30px;
            border-radius: 16px;

            background:
                linear-gradient(
                    rgba(20, 108, 46, 0.92),
                    rgba(30, 142, 62, 0.92)
                );

            text-align: center;
            color: #fff;
        }

        .cta-section h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .cta-section p {
            margin-bottom: 25px;
        }

        .cta-section .btn {
            background: #fff;
            color: var(--green-dark);
        }

        .cta-section .btn:hover {
            background: #f1f1f1;
        }

        /* =========================
           FOOTER
        ========================= */

        .site-footer {
            text-align: center;
            padding: 24px;
            color: var(--gray);
            font-size: 14px;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {

            .nav-container {
                flex-direction: column;
                gap: 12px;
            }

            .nav-links {
                gap: 18px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: 400px;
                padding: 100px 20px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 16px;
            }

            .about-section {
                grid-template-columns: 1fr;
            }

            .why-container {
                grid-template-columns: 1fr 1fr;
            }

            .facilities {
                grid-template-columns: 1fr;
            }

            .steps-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {

            .why-container {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 27px;
            }

            .section-title h2 {
                font-size: 27px;
            }

            .about-content h2 {
                font-size: 27px;
            }

            .cta-section h2 {
                font-size: 27px;
            }
        }

        /* =========================
           LOGIN / LOGOUT BUTTONS
        ========================= */

        .auth-btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .login-btn {
            background: #15803d;
            color: white !important;
        }

        .login-btn:hover {
            background: #11632f;
            transform: translateY(-2px);
        }

        .logout-btn {
            background: #dc2626;
            color: white !important;
        }

        .logout-btn:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        /* =========================
           EXTRA MOBILE RESPONSIVE FIXES
           Desktop UI remains unchanged
        ========================= */

        @media (max-width: 768px) {

            .nav-container {
                width: 100%;
                padding: 12px 16px;
            }

            .logo {
                text-align: center;
                line-height: 1.3;
            }

            .nav-links {
                width: 100%;
                gap: 10px 16px;
                align-items: center;
            }

            .nav-links a {
                font-size: 14px;
                white-space: nowrap;
            }

            .auth-btn {
                padding: 8px 14px;
            }

            .hero {
                padding: 80px 18px;
                min-height: 360px;
            }

            .hero h1 {
                max-width: 100%;
                overflow-wrap: anywhere;
            }

            .hero p {
                max-width: 100%;
            }

            .features,
            .about-section,
            .facilities-section {
                width: 100%;
            }

            .feature-card {
                min-width: 0;
            }

            .about-image {
                display: block;
                height: auto;
                max-height: 350px;
                aspect-ratio: 16 / 10;
            }

            .why-section,
            .steps-section {
                padding-left: 16px;
                padding-right: 16px;
            }

            .cta-section {
                width: calc(100% - 32px);
                padding: 40px 20px;
            }

            .cta-section h2,
            .section-title h2,
            .about-content h2 {
                overflow-wrap: anywhere;
            }
        }

        @media (max-width: 500px) {

            .nav-container {
                padding: 12px;
            }

            .nav-links {
                gap: 8px 12px;
            }

            .nav-links a {
                font-size: 13px;
                padding: 5px 1px;
            }

            .auth-btn {
                padding: 7px 10px;
            }

            .hero {
                min-height: 330px;
                padding: 65px 16px;
            }

            .hero h1 {
                font-size: 27px;
                line-height: 1.25;
            }

            .hero p {
                font-size: 15px;
                margin-bottom: 22px;
            }

            .btn-lg {
                padding: 12px 22px;
                font-size: 15px;
            }

            .features {
                margin: 40px auto;
                padding: 0 16px;
                gap: 16px;
            }

            .feature-card {
                min-height: 200px;
                height: auto;
                padding: 24px 18px;
            }

            .about-section {
                margin: 55px auto;
                padding: 0 16px;
                gap: 25px;
            }

            .about-image {
                width: 100%;
                height: auto;
            }

            .why-section {
                padding-top: 50px;
                padding-bottom: 50px;
                margin-top: 50px;
            }

            .why-container {
                gap: 14px;
            }

            .why-card {
                padding: 22px 14px;
                min-width: 0;
            }

            .facilities-section {
                margin: 55px auto;
                padding: 0 16px;
            }

            .facility {
                padding: 22px 16px;
            }

            .steps-section {
                padding-top: 50px;
                padding-bottom: 50px;
            }

            .step {
                padding: 18px 10px;
            }

            .cta-section {
                margin: 50px auto;
                padding: 35px 18px;
                border-radius: 12px;
            }

            .site-footer {
                padding: 20px 14px;
            }
        }

        @media (max-width: 360px) {

            .nav-links {
                gap: 7px 9px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .logo {
                font-size: 20px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .btn {
                padding: 9px 16px;
            }
        }


/* Mobile Hamburger Menu */

.menu-toggle {
    display: none;
    font-size: 28px;
    background: none;
    border: none;
    color: var(--green-dark);
    cursor: pointer;
}

/* Mobile View */

@media (max-width: 768px) {

    .nav-container {
        flex-direction: row !important;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }

    .menu-toggle {
        display: block;
    }

    .nav-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #fff;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 20px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }

    .nav-links.active {
        display: flex;
    }

    .nav-links a {
        width: 100%;
        text-align: center;
        padding: 10px;
    }

}
    </style>

</head>

<body>

    <!-- =========================
         NAVBAR
    ========================= -->

    <header class="navbar">

        <div class="nav-container">

            <a href="index.php" class="logo">
                5 STAR TURF
            </a>
			<button class="menu-toggle" id="menuToggle"
        aria-label="Toggle navigation"
        aria-expanded="false">
    ☰
</button>

            <nav class="nav-links">

                <a href="index.php" class="active">
                    Home
                </a>

                <a href="about.php">
                    About Us
                </a>

                <a href="gallery.php">
                    Gallery
                </a>

                <a href="booking.php">
                    Booking
                </a>

                <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true): ?>

                    <a href="logout.php" class="auth-btn logout-btn">
                        Logout
                    </a>

                <?php else: ?>

                    <a href="login.php" class="auth-btn login-btn">
                        Login
                    </a>

                <?php endif; ?>

            </nav>

        </div>

    </header>

    <!-- =========================
         HERO SECTION
    ========================= -->

    <section class="hero">

        <h1>
            Play. Book. Enjoy.
        </h1>

        <p>
            Book your turf slot quickly and easily.
        </p>

        <a href="booking.php" class="btn btn-primary btn-lg">
            Book a Slot
        </a>

    </section>

    <!-- =========================
         FEATURE CARDS
    ========================= -->

    <section class="features">

        <!-- CARD 1 -->

        <div
            class="feature-card"
            style="
                background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.45),
                    rgba(0, 0, 0, 0.45)
                ),
                url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-aSdqmPZyJNR3ecv6olgksDJVIwWTONo0H3HOTxlHsA&s=10');
            "
        >

            <h3>
                Premium Turf
            </h3>

            <p>
                High quality artificial grass,
                floodlights and proper boundary.
            </p>

        </div>

        <!-- CARD 2 -->

        <div
            class="feature-card"
            style="
                background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.45),
                    rgba(0, 0, 0, 0.45)
                ),
                url('https://content.jdmagicbox.com/v2/comp/yavatmal/u2/9999p7232.7232.250211221900.a8u2/catalogue/the-pusad-arena-pusad-town-yavatmal-sports-clubs-uzfmxhqu97-250.jpg');
            "
        >

            <h3>
                Easy Slot Booking
            </h3>

            <p>
                Pick your date and time slot
                and book it instantly.
            </p>

        </div>

        <!-- CARD 3 -->

        <div
            class="feature-card"
            style="
                background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.45),
                    rgba(0, 0, 0, 0.45)
                ),
                url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGToHijllZPF-ab5Gz4nVLgbSlPn-GwyjnzZQowOBaa8YwyN0FvrgLk1c&s=10');
            "
        >

            <h3>
                24x7 Support
            </h3>

            <p>
                Our team is always available
                to help you out.
            </p>

        </div>

    </section>

    <!-- =========================
         ABOUT 5 STAR TURF
    ========================= -->

    <section class="about-section">

        <div>

            <img
                src="images/itoms.jpg"
                alt="5 Star Turf"
                class="about-image"
            >

        </div>

        <div class="about-content">

            <h2>
                About 5 Star Turf
            </h2>

            <p>
                Welcome to 5 Star Turf, your perfect destination
                for an exciting and enjoyable football experience.
            </p>

            <p>
                We provide a clean, safe and professionally
                maintained turf where players can enjoy their
                game with friends, family and teammates.
            </p>

            <p>
                Our easy online booking system allows you to
                select your preferred date and time slot quickly.
            </p>

            <a href="about.php" class="btn btn-primary">
                Learn More
            </a>

        </div>

    </section>

    <!-- =========================
         WHY CHOOSE US
    ========================= -->

    <section class="why-section">

        <div class="section-title">

            <h2>
                Why Choose 5 Star Turf?
            </h2>

            <p>
                Everything you need for a great game.
            </p>

        </div>

        <div class="why-container">

            <div class="why-card">

                <div class="why-icon">
                    ⚽
                </div>

                <h3>
                    Quality Turf
                </h3>

                <p>
                    Well-maintained artificial grass
                    for a better playing experience.
                </p>

            </div>

            <div class="why-card">

                <div class="why-icon">
                    💡
                </div>

                <h3>
                    Flood Lights
                </h3>

                <p>
                    Enjoy your game comfortably
                    during evening and night hours.
                </p>

            </div>

            <div class="why-card">

                <div class="why-icon">
                    📅
                </div>

                <h3>
                    Easy Booking
                </h3>

                <p>
                    Select your preferred date and
                    time slot with ease.
                </p>

            </div>

            <div class="why-card">

                <div class="why-icon">
                    🏆
                </div>

                <h3>
                    Great Experience
                </h3>

                <p>
                    A comfortable environment for
                    players and teams.
                </p>

            </div>

        </div>

    </section>

    <!-- =========================
         FACILITIES
    ========================= -->

    <section class="facilities-section">

        <div class="section-title">

            <h2>
                Our Facilities
            </h2>

            <p>
                Designed to make your game more enjoyable.
            </p>

        </div>

        <div class="facilities">

            <div class="facility">

                <h3>
                    ⚽ Professional Turf
                </h3>

                <p>
                    Quality artificial grass suitable
                    for football and other sports.
                </p>

            </div>

            <div class="facility">

                <h3>
                    💡 LED Flood Lights
                </h3>

                <p>
                    Bright lighting for comfortable
                    evening and night matches.
                </p>

            </div>

            <div class="facility">

                <h3>
                    🚗 Parking
                </h3>

                <p>
                    Convenient parking space available
                    for players and visitors.
                </p>

            </div>

            <div class="facility">

                <h3>
                    🚿 Changing Area
                </h3>

                <p>
                    Comfortable space for players
                    to prepare before and after games.
                </p>

            </div>

            <div class="facility">

                <h3>
                    🧹 Clean Environment
                </h3>

                <p>
                    Regular maintenance keeps the
                    turf clean and ready to play.
                </p>

            </div>

            <div class="facility">

                <h3>
                    📞 Customer Support
                </h3>

                <p>
                    Get assistance whenever you
                    need help with your booking.
                </p>

            </div>

        </div>

    </section>

    <!-- =========================
         HOW BOOKING WORKS
    ========================= -->

    <section class="steps-section">

        <div class="section-title">

            <h2>
                How to Book Your Turf
            </h2>

            <p>
                Book your game in just three simple steps.
            </p>

        </div>

        <div class="steps-container">

            <div class="step">

                <div class="step-number">
                    1
                </div>

                <h3>
                    Choose Your Slot
                </h3>

                <p>
                    Select your preferred date
                    and available time slot.
                </p>

            </div>

            <div class="step">

                <div class="step-number">
                    2
                </div>

                <h3>
                    Enter Your Details
                </h3>

                <p>
                    Provide your name, contact
                    details and booking information.
                </p>

            </div>

            <div class="step">

                <div class="step-number">
                    3
                </div>

                <h3>
                    Confirm Booking
                </h3>

                <p>
                    Confirm your booking and
                    get ready to enjoy your game.
                </p>

            </div>

        </div>

    </section>

    <!-- =========================
         CALL TO ACTION
    ========================= -->

    <section class="cta-section">

        <h2>
            Ready to Play?
        </h2>

        <p>
            Book your turf today and enjoy
            an amazing playing experience.
        </p>

        <a href="booking.php" class="btn btn-lg">
            Book Your Slot
        </a>

    </section>

    <!-- =========================
         FOOTER
    ========================= -->

    <footer class="site-footer">

        &copy;

        <?php echo date('Y'); ?>

        5 Star Turf. All rights reserved.

    </footer>
	<script>
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.querySelector(".nav-links");

    menuToggle.addEventListener("click", function () {
        navLinks.classList.toggle("active");

        const isOpen = navLinks.classList.contains("active");

        menuToggle.setAttribute("aria-expanded", isOpen);
        menuToggle.innerHTML = isOpen ? "&times;" : "☰";
    });
</script>

</body>

</html>