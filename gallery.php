<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gallery - CityTurf</title>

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
           GALLERY SECTION
        ========================= */

        .page-section {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px 60px;
        }

        .page-section > h1 {
            color: var(--green-dark);
            font-size: 34px;
            margin-bottom: 10px;
            text-align: center;
        }

        .intro {
            text-align: center;
            color: var(--gray);
            margin-bottom: 35px;
        }


        /* =========================
           GALLERY GRID
        ========================= */

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }


        /* =========================
           GALLERY CARD
        ========================= */

        .gallery-card {
            height: 260px;

            border-radius: 15px;

            overflow: hidden;

            position: relative;

            background: #eee;

            box-shadow:
                0 5px 15px rgba(0, 0, 0, 0.08);
        }


        /* =========================
           IMAGE
        ========================= */

        .gallery-card img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            display: block;
        }


        /* =========================
           IMAGE OVERLAY
        ========================= */

        .gallery-overlay {
            position: absolute;

            left: 0;
            right: 0;
            bottom: 0;

            padding: 25px 20px 20px;

            color: #fff;

            background:
                linear-gradient(
                    transparent,
                    rgba(0, 0, 0, 0.80)
                );
        }

        .gallery-overlay h3 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .gallery-overlay p {
            font-size: 14px;
        }


        /* =========================
           BOOKING BOX
        ========================= */

        .booking-box {
            margin-top: 50px;

            padding: 35px;

            text-align: center;

            background: var(--green-light);

            border-radius: 15px;
        }

        .booking-box h2 {
            color: var(--green-dark);

            font-size: 27px;

            margin-bottom: 8px;
        }

        .booking-box p {
            color: #555;

            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;

            padding: 11px 25px;

            border-radius: 8px;

            font-weight: 600;

            background: var(--green);

            color: #fff;

            transition: 0.2s;
        }

        .btn:hover {
            background: var(--green-dark);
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

            .nav-links {
                display: none;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .gallery-card {
                height: 240px;
            }

            .page-section > h1 {
                font-size: 30px;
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

                <a href="about.php">
                    About Us
                </a>

                <a href="gallery.php" class="active">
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
         GALLERY
    ========================= -->

    <section class="page-section">

        <h1>
            Our Gallery
        </h1>

        <p class="intro">
            Take a look at our turf, facilities and memorable moments.
        </p>


        <!-- =========================
             GALLERY GRID
        ========================= -->

        <div class="gallery-grid">


            <!-- IMAGE 1 -->

            <div class="gallery-card">

                <img
                        src="images/badminton.jpeg"
                    alt="Premium Turf"
                >

                <div class="gallery-overlay">

                    <h3>
                        Premium Turf
                    </h3>

                    <p>
                        High quality artificial grass
                    </p>

                </div>

            </div>


            <!-- IMAGE 2 -->

            <div class="gallery-card">

               <img src="images/box-cricket.jpg" alt="Box Cricket">
                    alt="Football Ground"
                >

                <div class="gallery-overlay">

                    <h3>
                        Football Ground
                    </h3>

                    <p>
                        Perfect place for football matches
                    </p>

                </div>

            </div>


            <!-- IMAGE 3 -->

            <div class="gallery-card">

               <img src="images/cricket.jpeg" alt="Cricket">
                <div class="gallery-overlay">

                    <h3>
                        Modern Facilities
                    </h3>

                    <p>
                        Clean and well-maintained facilities
                    </p>

                </div>

            </div>


            <!-- IMAGE 4 -->

            <div class="gallery-card">

                <img src="images/football.jpeg" alt="Football">


                <div class="gallery-overlay">

                    <h3>
                        Professional Turf
                    </h3>

                    <p>
                        Comfortable playing environment
                    </p>

                </div>

            </div>


            <!-- IMAGE 5 -->

            <div class="gallery-card">

                <img src="images/tennis.jpeg" alt="Tennis">


                <div class="gallery-overlay">

                    <h3>
                        Night Matches
                    </h3>

                    <p>
                        Enjoy games under floodlights
                    </p>

                </div>

            </div>


            <!-- IMAGE 6 -->

            <div class="gallery-card">

                <img src="images/volleyball.jpeg" alt="Volleyball">

                <div class="gallery-overlay">

                    <h3>
                        Game Time
                    </h3>

                    <p>
                        Play. Book. Enjoy.
                    </p>

                </div>

            </div>


        </div>


        <!-- =========================
             BOOKING
        ========================= -->

        <div class="booking-box">

            <h2>
                Ready to Play?
            </h2>

            <p>
                Book your preferred slot and enjoy your game at CityTurf.
            </p>

            <a
                href="booking.php"
                class="btn"
            >
                Book a Slot
            </a>

        </div>


    </section>


    <!-- =========================
         FOOTER
    ========================= -->

    <footer class="site-footer">

        &copy;
        <?php echo date('Y'); ?>
        CityTurf. All rights reserved.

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