<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Enquiry | VaalCare Surgery & Clinic</title>

    <link
    rel="stylesheet"
    href="css/style.css">

    <script
    src="script.js"
    defer>
    </script>

</head>

<body>

<header>

    <div class="top">

        <a
        class="logo"
        href="index.php">

            <img
            src="images/logo.svg"
            alt="VaalCare Surgery and Clinic logo">

        </a>

        <button
        id="menuButton"
        class="btn">

            ☰

        </button>

        <nav
        id="mainNav"
        aria-label="Main navigation">

            <ul>

                <li>

                    <a
                    href="index.php"
                    id="navHome">

                        Home

                    </a>

                </li>

                <li>

                    <a
                    href="about.php"
                    id="navAbout">

                        About Us

                    </a>

                </li>

                <li>

                    <a
                    href="contact.php"
                    id="navContact">

                        Contact Us

                    </a>

                </li>

            </ul>

        </nav>

        <select
        id="languageSelector"
        class="language-selector">

            <option value="en">
                English
            </option>

            <option value="af">
                Afrikaans
            </option>

            <option value="zu">
                isiZulu
            </option>

        </select>

        <button
        id="darkModeBtn"
        class="btn">

            Dark Mode

        </button>

    </div>

</header>

<main>

    <section class="success-card">

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = htmlspecialchars(trim($_POST["Name"] ?? ""));
            $email = htmlspecialchars(trim($_POST["Email"] ?? ""));
            $topic = htmlspecialchars(trim($_POST["Topic"] ?? ""));
            $message = htmlspecialchars(trim($_POST["Message"] ?? ""));

            if (!empty($name) && !empty($email) && !empty($message)) {

                $data =
                    "====================================\n" .
                    "Date: " . date("Y-m-d H:i:s") . "\n" .
                    "Name: " . $name . "\n" .
                    "Email: " . $email . "\n" .
                    "Topic: " . $topic . "\n" .
                    "Message: " . $message . "\n" .
                    "====================================\n\n";

                file_put_contents(
                    "enquiries.txt",
                    $data,
                    FILE_APPEND
                );

                echo "<h1>Enquiry Received</h1>";

                echo "<p>
                Thank you,
                <strong>$name</strong>.
                Your enquiry has been submitted successfully.
                </p>";

                echo "<p><strong>Email:</strong> $email</p>";

                echo "<p><strong>Topic:</strong> $topic</p>";

                echo "<p><strong>Your Message:</strong></p>";

                echo "<p>$message</p>";

            } else {

                echo "<h1>Incomplete Enquiry</h1>";

                echo "<p>
                Please return to the contact page
                and complete all required fields.
                </p>";

            }

        } else {

            echo "<h1>General Enquiry</h1>";

            echo "<p>
            Please use the contact form
            to submit an enquiry.
            </p>";

        }

        ?>

        <br>

        <a
        class="btn"
        href="contact.php">

            Return to Contact Page

        </a>

    </section>

</main>

<footer>

    <p>

        <strong>

            VaalCare Surgery & Clinic

        </strong>

    </p>

    <p>

        123 University Way,
        Vanderbijlpark,
        Gauteng,
        1900

    </p>

    <p>

        Telephone:
        +27 (0)16 950 9000

    </p>

    <p id="developerFooter">

        Designed and Developed by
        Mohale Thabo Maphale

    </p>

    <p>

        &copy;
        <?php echo date("Y"); ?>

        VaalCare Surgery & Clinic.
        All rights reserved.

    </p>

</footer>

</body>

</html>