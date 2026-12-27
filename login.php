<?php

session_start();

require_once "configuration/database.php";

$loginError = "";


/* =========================
   REDIRECT PAGE
========================= */

$redirectTo = $_GET["redirect"] ?? "index.php";

/*
   Only allow these pages
*/
$allowedPages = [
    "index.php",
    "booking.php"
];

if (!in_array($redirectTo, $allowedPages, true)) {

    $redirectTo = "index.php";

}


/* =========================
   LOGIN
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");

    /*
       Get redirect value from hidden input
       because POST request won't automatically
       keep the GET parameter.
    */

    $redirectTo = $_POST["redirect"] ?? "index.php";


    /*
       Check allowed pages again
    */

    if (!in_array($redirectTo, $allowedPages, true)) {

        $redirectTo = "index.php";

    }


    /* =========================
       VALIDATE INPUT
    ========================= */

    if (
        empty($name) ||
        !preg_match("/^[0-9]{10}$/", $mobile)
    ) {

        $loginError =
            "Please enter a valid name and 10-digit mobile number.";

    } else {


        /* =========================
           CHECK USER IN DATABASE
        ========================= */

        $sql = "SELECT
                    id,
                    customer_name,
                    contact_number,
                    city
                FROM `user`
                WHERE customer_name = ?
                AND contact_number = ?";


        $stmt = $conn->prepare($sql);


        if (!$stmt) {

            die("Prepare failed: " . $conn->error);

        }


        $stmt->bind_param(
            "ss",
            $name,
            $mobile
        );


        $stmt->execute();


        $result = $stmt->get_result();


        /* =========================
           USER FOUND
        ========================= */

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();


            /* =========================
               CREATE SESSION
            ========================= */

            $_SESSION["logged_in"] = true;

            $_SESSION["user_id"] =
                $user["id"];

            $_SESSION["user_name"] =
                $user["customer_name"];

            $_SESSION["user_mobile"] =
                $user["contact_number"];

            $_SESSION["user_city"] =
                $user["city"];


            /* =========================
               GO BACK TO PREVIOUS PAGE
            ========================= */

            header(
                "Location: " . $redirectTo
            );

            exit();


        } else {

            /* =========================
               USER NOT FOUND
            ========================= */

            $loginError =
                "Name or mobile number is incorrect.";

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

<title>Login - 5 Star Turf</title>


<style>

* {

    box-sizing: border-box;

    margin: 0;

    padding: 0;

}


body {

    font-family:
        'Segoe UI',
        Arial,
        sans-serif;

    background: #f7faf8;

    color: #1a2e1f;

}


/* =========================
   LOGIN BOX
========================= */

.auth-box {

    width: 400px;

    max-width: 90%;

    margin: 100px auto;

    background: white;

    padding: 35px;

    border-radius: 14px;

    box-shadow:
        0 10px 30px rgba(0,0,0,0.08);

}


.auth-box h2 {

    text-align: center;

    margin-bottom: 25px;

    color: #146c2e;

}


/* =========================
   LABEL
========================= */

.auth-box label {

    display: block;

    font-weight: 600;

    margin-bottom: 7px;

}


/* =========================
   INPUT
========================= */

.auth-box input {

    width: 100%;

    padding: 12px;

    border: 1px solid #ddd;

    border-radius: 8px;

    margin-bottom: 18px;

    font-size: 14px;

    outline: none;

}


.auth-box input:focus {

    border-color: #1e8e3e;

}


/* =========================
   ERROR
========================= */

.form-error {

    background: #fdecea;

    color: #b3261e;

    padding: 10px;

    border-radius: 8px;

    margin-bottom: 15px;

    text-align: center;

}


/* =========================
   LOGIN BUTTON
========================= */

.btn {

    width: 100%;

    padding: 12px;

    border: none;

    border-radius: 8px;

    background: #1e8e3e;

    color: white;

    font-size: 16px;

    font-weight: 600;

    cursor: pointer;

}


.btn:hover {

    background: #146c2e;

}


/* =========================
   REGISTER BUTTON
========================= */

.register-btn {

    display: block;

    width: 100%;

    margin-top: 12px;

    padding: 12px;

    text-align: center;

    border: 2px solid #1e8e3e;

    border-radius: 8px;

    background: white;

    color: #1e8e3e;

    font-size: 15px;

    font-weight: 600;

    text-decoration: none;

}


.register-btn:hover {

    background: #1e8e3e;

    color: white;

}

.auth-box {
    position: relative;
}

.admin-icon {
    position: absolute;

    top: 15px;
    right: 15px;

    width: 32px;
    height: 32px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #1e8e3e;
    color: white;

    text-decoration: none;

    font-size: 16px;
    font-weight: 700;

    transition: 0.2s;
}

.admin-icon:hover {
    background: #146c2e;
    transform: scale(1.08);
}

</style>

</head>


<body>


<div class="auth-box">

		<a href="adminlogin.php" class="admin-icon" title="Admin Login">
				A
			</a>

    <h2>
        Sign In
    </h2>


    <?php if ($loginError): ?>

        <div class="form-error">

            <?php

            echo htmlspecialchars(
                $loginError
            );

            ?>

        </div>

    <?php endif; ?>


    <form
        method="POST"
        action="login.php"
    >


        <!-- =========================
             KEEP REDIRECT PAGE
        ========================== -->

        <input
            type="hidden"
            name="redirect"
            value="<?php echo htmlspecialchars($redirectTo); ?>"
        >


        <!-- =========================
             NAME
        ========================== -->

        <label for="name">

            Full Name

        </label>


        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your full name"
            required
        >


        <!-- =========================
             MOBILE
        ========================== -->

        <label for="mobile">

            Mobile Number

        </label>


        <input
            type="tel"
            id="mobile"
            name="mobile"
            placeholder="Enter 10 digit mobile number"
            pattern="[0-9]{10}"
            maxlength="10"
            required
        >


        <!-- =========================
             LOGIN
        ========================== -->

        <button
            type="submit"
            class="btn"
        >

            Sign In

        </button>


        <!-- =========================
             REGISTER
        ========================== -->

        <a
            href="registration.php"
            class="register-btn"
        >

            Register

        </a>


    </form>


</div>


</body>

</html>