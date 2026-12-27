<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - 5 Star Turf</title>

    <style>

        :root {
            --green: #16a34a;
            --green-dark: #15803d;
            --green-light: #f0fdf4;
            --dark: #0f172a;
            --dark-green: #052e16;
            --gray: #64748b;
            --white: #ffffff;
            --border: #e2e8f0;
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
           MAIN SECTION
        ========================= */

        .page-section {
            max-width: 1100px;

            margin: 55px auto;

            padding: 0 20px 60px;
        }


        .page-section > h1 {
            color: var(--green-dark);

            font-size: 38px;

            margin-bottom: 30px;

            text-align: center;
        }


        .page-intro {
            max-width: 750px;

            margin: -15px auto 40px;

            text-align: center;

            color: var(--gray);

            font-size: 16px;
        }


        /* =========================
           ABOUT BOX
        ========================= */

        .about-box {
            min-height: 380px;

            background: var(--green-light);

            border-radius: 18px;

            padding: 45px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 50px;

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }


        .about-info {
            flex: 1;
        }


        .about-info h2 {
            color: var(--green-dark);

            font-size: 30px;

            margin-bottom: 18px;
        }


        .about-info h3 {
            color: var(--dark);

            margin-bottom: 10px;

            font-size: 20px;
        }


        .about-info p {
            color: #334155;

            margin-bottom: 15px;
        }


        /* =========================
           OWNER IMAGE
        ========================= */

        .owner-area {
            width: 350px;

            display: flex;

            justify-content: center;

            align-items: center;
        }


        .owner-photo {
            width: 300px;

            height: 300px;

            object-fit: cover;

            border-radius: 15px;

            border: 5px solid #fff;

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }


        /* =========================
           INFO GRID
        ========================= */

        .info-grid {
            margin-top: 30px;

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 20px;
        }


        .info-card {
            background: #fff;

            border: 1px solid var(--border);

            padding: 27px 20px;

            border-radius: 14px;

            text-align: center;

            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04);

            transition: 0.2s;
        }


        .info-card:hover {
            border-color: var(--green);

            transform: translateY(-3px);
        }


        .info-icon {
            font-size: 30px;

            margin-bottom: 10px;
        }


        .info-card h3 {
            color: var(--green-dark);

            margin-bottom: 8px;

            font-size: 19px;
        }


        .info-card p {
            color: #555;
        }


        /* =========================
           MISSION VISION
        ========================= */

        .mission-section {
            margin-top: 70px;
        }


        .section-title {
            text-align: center;

            margin-bottom: 35px;
        }


        .section-title h2 {
            font-size: 32px;

            color: var(--green-dark);

            margin-bottom: 8px;
        }


        .section-title p {
            color: var(--gray);
        }


        .mission-grid {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 25px;
        }


        .mission-card {
            padding: 35px;

            border-radius: 15px;

            border: 1px solid var(--border);

            background: #fff;

            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.05);
        }


        .mission-card h3 {
            color: var(--green-dark);

            font-size: 23px;

            margin-bottom: 12px;
        }


        .mission-card p {
            color: var(--gray);

            font-size: 15px;
        }


        /* =========================
           WHAT WE OFFER
        ========================= */

        .offer-section {
            margin-top: 75px;

            background: var(--green-light);

            padding: 60px 30px;

            border-radius: 18px;
        }


        .offer-grid {
            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 20px;
        }


        .offer-card {
            background: #fff;

            padding: 28px 20px;

            border-radius: 12px;

            text-align: center;

            border: 1px solid #e5e7eb;
        }


        .offer-icon {
            font-size: 35px;

            margin-bottom: 12px;
        }


        .offer-card h3 {
            color: var(--dark);

            margin-bottom: 8px;

            font-size: 19px;
        }


        .offer-card p {
            color: var(--gray);

            font-size: 14px;
        }


        /* =========================
           WHY CHOOSE US
        ========================= */

        .why-section {
            margin-top: 75px;
        }


        .why-grid {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 20px;
        }


        .why-card {
            text-align: center;

            padding: 28px 18px;

            border-radius: 13px;

            background: #fff;

            border: 1px solid var(--border);

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }


        .why-card h3 {
            color: var(--green-dark);

            font-size: 18px;

            margin-bottom: 8px;
        }


        .why-card p {
            color: var(--gray);

            font-size: 14px;
        }


        .why-icon {
            font-size: 34px;

            margin-bottom: 12px;
        }


        /* =========================
           EXPERIENCE SECTION
        ========================= */

        .experience-section {
            margin-top: 75px;

            background: var(--dark-green);

            color: #fff;

            border-radius: 18px;

            padding: 55px 30px;

            text-align: center;
        }


        .experience-section h2 {
            font-size: 30px;

            margin-bottom: 12px;
        }


        .experience-section p {
            max-width: 750px;

            margin: 0 auto 25px;

            color: #d1fae5;
        }


        .experience-list {
            display: flex;

            justify-content: center;

            flex-wrap: wrap;

            gap: 15px;

            margin-top: 25px;
        }


        .experience-item {
            background: rgba(255,255,255,0.08);

            border: 1px solid rgba(255,255,255,0.15);

            padding: 12px 20px;

            border-radius: 30px;

            font-size: 14px;
        }


        /* =========================
           CTA
        ========================= */

        .cta-section {
            margin-top: 70px;

            padding: 50px 25px;

            text-align: center;

            background:
                linear-gradient(
                    135deg,
                    var(--green),
                    var(--green-dark)
                );

            color: #fff;

            border-radius: 18px;
        }


        .cta-section h2 {
            font-size: 30px;

            margin-bottom: 10px;
        }


        .cta-section p {
            margin-bottom: 25px;
        }


        .cta-button {
            display: inline-block;

            background: #fff;

            color: var(--green-dark);

            padding: 13px 28px;

            border-radius: 8px;

            font-weight: 700;

            transition: 0.2s;
        }


        .cta-button:hover {
            background: #f1f5f9;
        }


        /* =========================
           FOOTER
        ========================= */

        .site-footer {
            text-align: center;

            padding: 25px;

            color: var(--gray);

            font-size: 14px;

            border-top: 1px solid #eee;

            margin-top: 40px;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .why-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .offer-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }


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


            .about-box {
                flex-direction: column-reverse;

                padding: 30px 20px;

                text-align: center;
            }


            .owner-area {
                width: 100%;
            }


            .owner-photo {
                width: 240px;

                height: 240px;
            }


            .info-grid {
                grid-template-columns: 1fr;
            }


            .mission-grid {
                grid-template-columns: 1fr;
            }


            .offer-grid {
                grid-template-columns: 1fr;
            }


            .why-grid {
                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 500px) {

            .page-section > h1 {
                font-size: 30px;
            }


            .section-title h2 {
                font-size: 27px;
            }


            .about-info h2 {
                font-size: 26px;
            }


            .experience-section h2,
            .cta-section h2 {
                font-size: 26px;
            }

        }
		
		/* Common Login / Logout Button */
.auth-btn {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 6px;
    color: white !important;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}

/* Login Button - Green */
.login-btn {
    background-color: #16a34a;
}

.login-btn:hover {
    background-color: #15803d;
}

/* Logout Button - Red */
.logout-btn {
    background-color: #dc2626;
}

.logout-btn:hover {
    background-color: #b91c1c;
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

                <a href="index.php">
                    Home
                </a>

                <a href="about.php" class="active">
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
         MAIN CONTENT
    ========================= -->

    <section class="page-section">


        <h1>
            About 5 Star Turf
        </h1>


        <p class="page-intro">
            Your trusted destination for football, cricket and
            recreational sports. We provide a clean, safe and
            professionally maintained environment for players.
        </p>



        <!-- =========================
             MAIN ABOUT
        ========================= -->

        <div class="about-box">


            <!-- LEFT INFORMATION -->

            <div class="about-info">

                <h2>
                    5 Star Club
                </h2>


                <h3>
                    Our Story
                </h3>


                <p>
                    5 Star Turf was started with a vision to provide
                    a quality and affordable sports facility for the
                    local community.
                </p>


                <p>
                    Since 2015, we have been providing players with
                    a clean, safe and professional environment for
                    football, cricket and other recreational activities.
                </p>


                <p>
                    Our turf is equipped with quality artificial grass,
                    floodlights, changing facilities and convenient
                    parking.
                </p>


                <p>
                    Our aim is to make sports easy and enjoyable for
                    everyone by providing a simple and convenient
                    booking experience.
                </p>

            </div>



            <!-- OWNER IMAGE -->

            <div class="owner-area">

                <img
                    src="images/owner.png"
                    alt="5 Star Turf Owner"
                    class="owner-photo"
                >

            </div>


        </div>



        <!-- =========================
             LOCATION / TIMING / CONTACT
        ========================= -->

        <div class="info-grid">


            <div class="info-card">

                <div class="info-icon">
                    📍
                </div>

                <h3>
                    Location
                </h3>

                <p>
                    Borgone, Karnataka
                </p>

            </div>



            <div class="info-card">

                <div class="info-icon">
                    🕐
                </div>

                <h3>
                    Timings
                </h3>

                <p>
                    6:00 AM – 11:00 PM
                </p>

                <p>
                    All Days
                </p>

            </div>



            <div class="info-card">

                <div class="info-icon">
                    📞
                </div>

                <h3>
                    Contact
                </h3>

                <p>
                    +91 98765 43210
                </p>

            </div>


        </div>



        <!-- =========================
             MISSION & VISION
        ========================= -->

        <section class="mission-section">


            <div class="section-title">

                <h2>
                    Our Mission & Vision
                </h2>

                <p>
                    Our goal is to make sports accessible and enjoyable.
                </p>

            </div>


            <div class="mission-grid">


                <div class="mission-card">

                    <h3>
                        🎯 Our Mission
                    </h3>

                    <p>
                        Our mission is to provide a high-quality,
                        safe and affordable sports environment where
                        players of all skill levels can enjoy their
                        favourite games.
                    </p>

                </div>



                <div class="mission-card">

                    <h3>
                        👁️ Our Vision
                    </h3>

                    <p>
                        We aim to become a trusted sports destination
                        for the local community by offering excellent
                        facilities, easy booking and a great sporting
                        experience.
                    </p>

                </div>


            </div>

        </section>



    

        



        <!-- =========================
             TURF EXPERIENCE
        ========================= -->

        <section class="experience-section">

            <h2>
                Experience the 5 Star Difference
            </h2>


            <p>
                Whether you are playing with friends, training with
                your team or enjoying a weekend match, 5 Star Turf
                provides a place where you can focus on the game
                and enjoy every moment.
            </p>


            <div class="experience-list">

                <div class="experience-item">
                    ⚽ Quality Playing Surface
                </div>

                <div class="experience-item">
                    💡 Evening Matches
                </div>

                <div class="experience-item">
                    🏆 Team Games
                </div>

                <div class="experience-item">
                    📅 Easy Reservations
                </div>

                <div class="experience-item">
                    🚗 Convenient Parking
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
                Choose your preferred date and time
                and book your turf today.
            </p>


            <a
                href="booking.php"
                class="cta-button"
            >
                Book Your Slot
            </a>

        </section>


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