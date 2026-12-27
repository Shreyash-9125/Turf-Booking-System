<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Customer Registration | 5 Star Turf</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px 15px;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.58),
                    rgba(0, 0, 0, 0.58)
                ),
                url("assets/slider.jpg");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }


        /* ================================
           REGISTRATION CARD
        ================================= */

        .register-container {

            width: 560px;

            max-width: 95%;

            background: rgba(255, 255, 255, 0.98);

            padding: 40px 45px;

            border-radius: 22px;

            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.40);
        }


        /* ================================
           LOGO
        ================================= */

        .logo {

            text-align: center;

            margin-bottom: 8px;
        }


        .logo h1 {

            font-size: 32px;

            color: #159447;

            font-weight: 800;

            letter-spacing: 1px;
        }


        .logo span {

            color: #222;
        }


        .subtitle {

            text-align: center;

            color: #777;

            font-size: 14px;

            margin-bottom: 30px;
        }


        /* ================================
           FORM
        ================================= */

        .form-group {

            margin-bottom: 20px;
        }


        label {

            display: block;

            font-size: 14px;

            font-weight: bold;

            color: #222;

            margin-bottom: 8px;
        }


        .input-box {

            position: relative;
        }


        .input-icon {

            position: absolute;

            left: 15px;

            top: 50%;

            transform: translateY(-50%);

            font-size: 18px;

            z-index: 2;
        }


        input {

            width: 100%;

            padding: 14px 15px 14px 48px;

            border: 2px solid #e5e5e5;

            border-radius: 10px;

            outline: none;

            font-size: 15px;

            transition: 0.2s;

            background: white;
        }


        input:focus {

            border-color: #159447;

            box-shadow:
                0 0 0 3px rgba(21, 148, 71, 0.12);
        }


        input.valid {

            border-color: #159447;
        }


        input.invalid {

            border-color: #dc2626;
        }


        .validation {

            font-size: 12px;

            margin-top: 6px;

            color: #777;
        }


        /* ================================
           TERMS CHECKBOX
        ================================= */

        .terms-box {

            display: flex;

            align-items: flex-start;

            gap: 10px;

            margin-top: 5px;

            margin-bottom: 20px;

            padding: 13px;

            background: #f8faf8;

            border: 1px solid #e2e8e2;

            border-radius: 10px;
        }


        .terms-box input[type="checkbox"] {

            width: 18px;

            height: 18px;

            margin-top: 2px;

            accent-color: #159447;

            cursor: pointer;

            flex-shrink: 0;
        }


        .terms-text {

            font-size: 13px;

            line-height: 1.5;

            color: #555;
        }


        .terms-text a {

            color: #159447;

            font-weight: bold;

            text-decoration: none;

            cursor: pointer;
        }


        .terms-text a:hover {

            text-decoration: underline;
        }


        /* ================================
           SHOW RULES BUTTON
        ================================= */

        .rules-btn {

            width: 100%;

            padding: 11px;

            margin-bottom: 20px;

            border: 1px solid #159447;

            border-radius: 9px;

            background: white;

            color: #159447;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }


        .rules-btn:hover {

            background: #f0fdf4;
        }


        /* ================================
           REGISTER BUTTON
        ================================= */

        .register-btn {

            width: 100%;

            padding: 15px;

            border: none;

            border-radius: 10px;

            background:
                linear-gradient(
                    135deg,
                    #16a34a,
                    #087f3d
                );

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }


        .register-btn:hover {

            transform: translateY(-2px);

            box-shadow:
                0 8px 18px rgba(21, 148, 71, 0.30);
        }


        .register-btn:active {

            transform: translateY(0);
        }


        /* ================================
           INFO
        ================================= */

        .info {

            margin-top: 20px;

            padding: 12px;

            background: #f0fdf4;

            border-radius: 8px;

            text-align: center;

            font-size: 12px;

            color: #166534;
        }


        /* ================================
           LOGIN
        ================================= */

        .login-text {

            text-align: center;

            margin-top: 22px;

            font-size: 14px;

            color: #666;
        }


        .login-text a {

            color: #159447;

            font-weight: bold;

            text-decoration: none;
        }


        .login-text a:hover {

            text-decoration: underline;
        }


        /* ================================
           RULES POPUP
        ================================= */

        .modal {

            display: none;

            position: fixed;

            z-index: 1000;

            left: 0;

            top: 0;

            width: 100%;

            height: 100%;

            background:
                rgba(0, 0, 0, 0.65);

            justify-content: center;

            align-items: center;

            padding: 20px;
        }


        .modal-content {

            width: 500px;

            max-width: 100%;

            max-height: 85vh;

            overflow-y: auto;

            background: white;

            border-radius: 18px;

            padding: 30px;

            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.4);

            position: relative;
        }


        .modal-title {

            text-align: center;

            color: #159447;

            font-size: 24px;

            margin-bottom: 20px;
        }


        .close-btn {

            position: absolute;

            right: 20px;

            top: 15px;

            font-size: 28px;

            color: #555;

            cursor: pointer;

            background: none;

            border: none;
        }


        .close-btn:hover {

            color: #dc2626;
        }


        .rules-list {

            padding-left: 20px;
        }


        .rules-list li {

            margin-bottom: 13px;

            color: #444;

            font-size: 14px;

            line-height: 1.5;
        }


        .rules-heading {

            color: #222;

            font-weight: bold;

            margin-bottom: 15px;

            font-size: 15px;
        }


        .modal-agree {

            margin-top: 20px;

            width: 100%;

            padding: 12px;

            background: #159447;

            color: white;

            border: none;

            border-radius: 8px;

            font-weight: bold;

            cursor: pointer;
        }


        /* ================================
           MOBILE
        ================================= */

        @media (max-width: 600px) {

            body {

                padding: 20px 10px;

                align-items: flex-start;
            }


            .register-container {

                width: 100%;

                padding: 30px 22px;

                margin-top: 20px;
            }


            .logo h1 {

                font-size: 27px;
            }


            .modal-content {

                padding: 25px 20px;
            }
        }

    </style>

</head>


<body>


    <!-- =================================
         REGISTRATION CARD
    ================================= -->

    <div class="register-container">


        <!-- LOGO -->

        <div class="logo">

            <h1>
                 5 STAR <span>TURF</span>
            </h1>

        </div>


        <p class="subtitle">
            Register now and book your turf slot
        </p>


        <form id="registerForm" action="register_process.php" method="POST">


            <!-- ============================
                 CUSTOMER NAME
            ============================= -->

            <div class="form-group">

                <label for="name">
                    Customer Name
                </label>


                <div class="input-box">

                    <span class="input-icon">
                        👤
                    </span>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        maxlength="50"
                        autocomplete="name"
                        required
                    >

                </div>


                <div
                    class="validation"
                    id="nameMessage"
                >
                    Enter your name using letters only.
                </div>

            </div>



            <!-- ============================
                 CONTACT NUMBER
            ============================= -->

            <div class="form-group">

                <label for="contact">
                    Contact Number
                </label>


                <div class="input-box">

                    <span class="input-icon">
                        📱
                    </span>


                    <input
                        type="tel"
                        id="contact"
                        name="contact"
                        placeholder="Enter 10-digit mobile number"
                        maxlength="10"
                        inputmode="numeric"
                        autocomplete="tel"
                        required
                    >

                </div>


                <div
                    class="validation"
                    id="contactMessage"
                >
                    Enter a valid 10-digit Indian mobile number.
                </div>

            </div>



            <!-- ============================
                 CITY
            ============================= -->

            <div class="form-group">

                <label for="city">
                    City
                </label>


                <div class="input-box">

                    <span class="input-icon">
                        📍
                    </span>


                    <input
                        type="text"
                        id="city"
                        name="city"
                        placeholder="Enter your city"
                        maxlength="50"
                        autocomplete="address-level2"
                        required
                    >

                </div>


                <div
                    class="validation"
                    id="cityMessage"
                >
                    Enter the city where you live.
                </div>

            </div>



            <!-- ============================
                 SHOW RULES
            ============================= -->

            <button
                type="button"
                class="rules-btn"
                id="showRules"
            >
                📋 View Turf Rules & Terms
            </button>



            <!-- ============================
                 TERMS CHECKBOX
            ============================= -->

            <div class="terms-box">

                <input
                    type="checkbox"
                    id="terms"
                    name="terms"
                >


                <div class="terms-text">

                    I agree to the

                    <a id="termsLink">
                        Terms & Conditions
                    </a>

                    and turf rules.

                </div>

            </div>



            <!-- ============================
                 REGISTER
            ============================= -->

            <button
                type="submit"
                class="register-btn"
            >
                Register & Continue ⚽
            </button>


        </form>



        <!-- INFO -->

        <div class="info">

            🔒 Your name, contact number and city
            are used for turf booking.

        </div>



        <!-- LOGIN -->

        <div class="login-text">

            Already registered?

            <a href="login.php">
                Login here
            </a>

        </div>


    </div>



    <!-- =================================
         RULES MODAL
    ================================= -->

    <div
        class="modal"
        id="rulesModal"
    >


        <div class="modal-content">


            <button
                class="close-btn"
                id="closeRules"
            >
                ×
            </button>


            <h2 class="modal-title">
                ⚽ Turf Rules & Terms
            </h2>


            <p class="rules-heading">
                Please read the following rules before booking:
            </p>


            <ol class="rules-list">

                <li>
                    Customers must provide correct name,
                    contact number and city during registration.
                </li>

                <li>
                    A booked turf slot should be used only
                    during the selected date and time.
                </li>

                <li>
                    Customers should arrive on time for
                    their booked slot.
                </li>

                <li>
                    Customers must maintain cleanliness
                    inside and around the turf.
                </li>

                <li>
                    Any damage to turf equipment or property
                    may be subject to applicable charges.
                </li>

                <li>
                    Customers must follow the instructions
                    given by the turf management.
                </li>

                <li>
                    Bookings should not be transferred to
                    another person without permission.
                </li>

                <li>
                    Cancellation and refund policies are
                    subject to the turf management rules.
                </li>

                <li>
                    Customers are responsible for their
                    personal belongings.
                </li>

                <li>
                    By registering, you confirm that the
                    information provided by you is correct
                    and that you agree to follow the turf rules.
                </li>

            </ol>


            <button
                class="modal-agree"
                id="agreeRules"
            >
                I Understand & Agree
            </button>


        </div>

    </div>



    <!-- =================================
         JAVASCRIPT
    ================================= -->

    <script>


        /* ===============================
           GET ELEMENTS
        =============================== */

        const nameInput =
            document.getElementById("name");

        const contactInput =
            document.getElementById("contact");

        const cityInput =
            document.getElementById("city");

        const terms =
            document.getElementById("terms");

        const nameMessage =
            document.getElementById("nameMessage");

        const contactMessage =
            document.getElementById("contactMessage");

        const cityMessage =
            document.getElementById("cityMessage");

        const registerForm =
            document.getElementById("registerForm");


        /* ===============================
           NAME VALIDATION
        =============================== */

        nameInput.addEventListener(
            "input",
            function () {

                this.value =
                    this.value.replace(
                        /[^a-zA-Z ]/g,
                        ""
                    );

                const name =
                    this.value.trim();


                if (
                    /^[a-zA-Z ]{2,50}$/.test(name)
                ) {

                    this.classList.add("valid");

                    this.classList.remove("invalid");

                    nameMessage.textContent =
                        "✓ Name looks valid";

                    nameMessage.style.color =
                        "#159447";

                }

                else {

                    this.classList.remove("valid");

                    if (name.length > 0) {

                        this.classList.add("invalid");

                        nameMessage.textContent =
                            "Please enter a valid name.";

                        nameMessage.style.color =
                            "#dc2626";

                    }

                    else {

                        this.classList.remove(
                            "invalid"
                        );

                        nameMessage.textContent =
                            "Enter your name using letters only.";

                        nameMessage.style.color =
                            "#777";
                    }
                }

            }
        );



        /* ===============================
           CONTACT VALIDATION
        =============================== */

        contactInput.addEventListener(
            "input",
            function () {

                this.value =
                    this.value.replace(
                        /[^0-9]/g,
                        ""
                    );

                const contact =
                    this.value;


                if (
                    /^[6-9][0-9]{9}$/.test(contact)
                ) {

                    this.classList.add("valid");

                    this.classList.remove(
                        "invalid"
                    );

                    contactMessage.textContent =
                        "✓ Valid mobile number";

                    contactMessage.style.color =
                        "#159447";

                }

                else {

                    this.classList.remove(
                        "valid"
                    );


                    if (contact.length > 0) {

                        this.classList.add(
                            "invalid"
                        );

                        contactMessage.textContent =
                            "Enter a valid 10-digit number starting with 6-9";

                        contactMessage.style.color =
                            "#dc2626";

                    }

                    else {

                        this.classList.remove(
                            "invalid"
                        );

                        contactMessage.textContent =
                            "Enter a valid 10-digit Indian mobile number.";

                        contactMessage.style.color =
                            "#777";
                    }
                }

            }
        );



        /* ===============================
           CITY VALIDATION
        =============================== */

        cityInput.addEventListener(
            "input",
            function () {

                this.value =
                    this.value.replace(
                        /[^a-zA-Z ]/g,
                        ""
                    );

                const city =
                    this.value.trim();


                if (
                    /^[a-zA-Z ]{2,50}$/.test(city)
                ) {

                    this.classList.add("valid");

                    this.classList.remove(
                        "invalid"
                    );

                    cityMessage.textContent =
                        "✓ City looks valid";

                    cityMessage.style.color =
                        "#159447";

                }

                else {

                    this.classList.remove(
                        "valid"
                    );


                    if (city.length > 0) {

                        this.classList.add(
                            "invalid"
                        );

                        cityMessage.textContent =
                            "Please enter a valid city.";

                        cityMessage.style.color =
                            "#dc2626";

                    }

                    else {

                        this.classList.remove(
                            "invalid"
                        );

                        cityMessage.textContent =
                            "Enter the city where you live.";

                        cityMessage.style.color =
                            "#777";
                    }
                }

            }
        );



        /* ===============================
           RULES MODAL
        =============================== */

        const rulesModal =
            document.getElementById("rulesModal");

        const showRules =
            document.getElementById("showRules");

        const closeRules =
            document.getElementById("closeRules");

        const agreeRules =
            document.getElementById("agreeRules");

        const termsLink =
            document.getElementById("termsLink");



        showRules.addEventListener(
            "click",
            function () {

                rulesModal.style.display =
                    "flex";

            }
        );


        termsLink.addEventListener(
            "click",
            function () {

                rulesModal.style.display =
                    "flex";

            }
        );


        closeRules.addEventListener(
            "click",
            function () {

                rulesModal.style.display =
                    "none";

            }
        );


        agreeRules.addEventListener(
            "click",
            function () {

                terms.checked = true;

                rulesModal.style.display =
                    "none";

            }
        );


        /* Close modal by clicking outside */

        rulesModal.addEventListener(
            "click",
            function (event) {

                if (
                    event.target === rulesModal
                ) {

                    rulesModal.style.display =
                        "none";

                }

            }
        );



       /* ===============================
   FORM SUBMIT
================================ */

registerForm.addEventListener(
    "submit",
    function (event) {

        const name =
            nameInput.value.trim();

        const contact =
            contactInput.value.trim();

        const city =
            cityInput.value.trim();


        const validName =
            /^[a-zA-Z ]{2,50}$/.test(name);

        const validContact =
            /^[6-9][0-9]{9}$/.test(contact);

        const validCity =
            /^[a-zA-Z ]{2,50}$/.test(city);


        if (!validName) {

            event.preventDefault();

            alert("Please enter a valid name.");

            nameInput.focus();

            return;
        }


        if (!validContact) {

            event.preventDefault();

            alert("Please enter a valid 10-digit contact number.");

            contactInput.focus();

            return;
        }


        if (!validCity) {

            event.preventDefault();

            alert("Please enter a valid city.");

            cityInput.focus();

            return;
        }


        if (!terms.checked) {

            event.preventDefault();

            alert(
                "Please read and accept the Terms & Conditions and Turf Rules."
            );

            return;
        }

        // DO NOT prevent default here.
        // Form will submit to register_process.php.

    }
);

    </script>


</body>

</html>