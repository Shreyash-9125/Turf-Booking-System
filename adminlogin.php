<?php

session_start();

require_once "configuration/database.php";

$loginError = "";


/* =========================
   ADMIN LOGIN
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userid = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";


    /* =========================
       VALIDATION
    ========================= */

    if (empty($userid) || empty($password)) {

        $loginError = "Please enter admin username and password.";

    } else {


        /* =========================
           CHECK ADMIN DATABASE
        ========================= */

        $sql = "SELECT userid, password
                FROM admin
                WHERE userid = ?";


        $stmt = $conn->prepare($sql);


        if (!$stmt) {

            die("Database error: " . $conn->error);

        }


        $stmt->bind_param("s", $userid);

        $stmt->execute();

        $result = $stmt->get_result();


        /* =========================
           ADMIN FOUND
        ========================= */

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();


            /* =========================
               PASSWORD CHECK
            ========================= */

            if ($password === $admin["password"]) {


                /* =========================
                   CREATE ADMIN SESSION
                ========================= */

                $_SESSION["admin_logged_in"] = true;

                $_SESSION["admin_userid"] =
                    $admin["userid"];


                /* =========================
                   REDIRECT TO ADMIN PAGE
                ========================= */

                header("Location: admin.php");

                exit();


            } else {

                $loginError =
                    "Invalid admin username or password.";

            }


        } else {

            $loginError =
                "Invalid admin username or password.";

        }


        $stmt->close();

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Admin Login - 5 Star Turf</title>


<style>

/* =========================
   RESET
========================= */

* {

    box-sizing: border-box;

    margin: 0;

    padding: 0;

}


/* =========================
   BODY
========================= */

body {

    font-family:
        'Segoe UI',
        Arial,
        sans-serif;

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #071f12,
            #0d3b20,
            #146c2e
        );

    color: #17251b;

}


/* =========================
   ADMIN LOGIN BOX
========================= */

.admin-box {

    width: 420px;

    max-width: 90%;

    padding: 38px;

    background: white;

    border-radius: 20px;

    box-shadow:
        0 25px 60px rgba(0,0,0,0.35);

    position: relative;

}


/* =========================
   ADMIN ICON
========================= */

.admin-avatar {

    width: 78px;

    height: 78px;

    margin: 0 auto 18px;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #146c2e,
            #1e8e3e
        );

    color: white;

    font-size: 34px;

    box-shadow:
        0 8px 20px rgba(30,142,62,0.35);

}


/* =========================
   TITLE
========================= */

.admin-box h1 {

    text-align: center;

    color: #146c2e;

    font-size: 28px;

    margin-bottom: 6px;

}


.admin-subtitle {

    text-align: center;

    color: #777;

    font-size: 14px;

    margin-bottom: 22px;

}


/* =========================
   ADMIN BADGE
========================= */

.admin-badge {

    display: table;

    margin: 0 auto 25px;

    padding: 6px 14px;

    border-radius: 20px;

    background: #eaf7ee;

    color: #146c2e;

    font-size: 12px;

    font-weight: 700;

    letter-spacing: 1px;

}


/* =========================
   ERROR
========================= */

.form-error {

    background: #fdecea;

    color: #b3261e;

    padding: 11px;

    border-radius: 9px;

    margin-bottom: 18px;

    text-align: center;

    font-size: 13px;

}


/* =========================
   FORM GROUP
========================= */

.form-group {

    margin-bottom: 20px;

}


.form-group label {

    display: block;

    font-size: 14px;

    font-weight: 600;

    margin-bottom: 8px;

    color: #26352b;

}


/* =========================
   INPUT
========================= */

.input-wrapper {

    position: relative;

}


.input-wrapper span {

    position: absolute;

    left: 14px;

    top: 50%;

    transform: translateY(-50%);

    font-size: 17px;

    color: #1e8e3e;

}


.input-wrapper input {

    width: 100%;

    padding: 13px 14px 13px 43px;

    border: 1px solid #d8dedb;

    border-radius: 10px;

    font-size: 14px;

    outline: none;

    transition: 0.2s;

}


.input-wrapper input:focus {

    border-color: #1e8e3e;

    box-shadow:
        0 0 0 3px rgba(30,142,62,0.10);

}


/* =========================
   LOGIN BUTTON
========================= */

.admin-btn {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 10px;

    background:
        linear-gradient(
            135deg,
            #146c2e,
            #1e8e3e
        );

    color: white;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.2s;

    box-shadow:
        0 8px 18px rgba(30,142,62,0.25);

}


.admin-btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 12px 24px rgba(30,142,62,0.35);

}


/* =========================
   BACK BUTTON
========================= */

.back-btn {

    display: block;

    text-align: center;

    margin-top: 18px;

    color: #666;

    text-decoration: none;

    font-size: 13px;

}


.back-btn:hover {

    color: #146c2e;

}


/* =========================
   SECURITY TEXT
========================= */

.security-text {

    text-align: center;

    margin-top: 24px;

    font-size: 11px;

    color: #999;

}


/* =========================
   MOBILE
========================= */

@media (max-width: 500px) {

    .admin-box {

        padding: 28px 22px;

    }

    .admin-box h1 {

        font-size: 24px;

    }

}

</style>

</head>


<body>


<div class="admin-box">


    <!-- ADMIN ICON -->

    <div class="admin-avatar">

        🛡️

    </div>


    <!-- TITLE -->

    <h1>

        Admin Login

    </h1>


    <div class="admin-subtitle">

        Welcome to 5 Star Turf Management

    </div>


    <!-- BADGE -->

    <div class="admin-badge">

        ADMIN ACCESS

    </div>


    <!-- ERROR MESSAGE -->

    <?php if ($loginError): ?>

        <div class="form-error">

            <?php

            echo htmlspecialchars($loginError);

            ?>

        </div>

    <?php endif; ?>


    <!-- LOGIN FORM -->

    <form
        method="POST"
        action="adminlogin.php"
    >


        <!-- USERNAME -->

        <div class="form-group">

            <label for="username">

                Admin Username

            </label>


            <div class="input-wrapper">

                <span></span>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter admin username"
                    required
                    autocomplete="username"
                >

            </div>

        </div>


        <!-- PASSWORD -->

        <div class="form-group">

            <label for="password">

                Admin Password

            </label>


            <div class="input-wrapper">

                <span></span>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter admin password"
                    required
                    autocomplete="current-password"
                >

            </div>

        </div>


        <!-- LOGIN BUTTON -->

        <button
            type="submit"
            class="admin-btn"
        >

             &nbsp; Sign In as Admin

        </button>


    </form>


    <!-- BACK TO USER LOGIN -->

    <a
        href="login.php"
        class="back-btn"
    >

        ← Back to User Login

    </a>


    <!-- SECURITY -->

    <div class="security-text">

        🔒 Authorized administrator access only

    </div>


</div>


</body>

</html>