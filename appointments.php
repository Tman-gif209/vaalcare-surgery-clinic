<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Confirmed | VaalCare Surgery & Clinic</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>

    <div class="top">

        <a class="logo" href="index.php">
            <img
                src="images/logo.svg"
                alt="VaalCare Surgery and Clinic logo">
        </a>

        <button id="menuButton" class="btn">
            Menu
        </button>
        <nav aria-label="Main navigation">

            <ul>

                <li>
                    <a href="index.php">
                        Home
                    </a>
                </li>

                <li>
                    <a href="about.php">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="contact.php">
                        Contact Us
                    </a>
                </li>

            </ul>

        </nav>

    </div>

    <select id="languageSelector">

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

</header>

<main>

<?php

$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$date = htmlspecialchars(trim($_POST['date'] ?? ''));
$time = htmlspecialchars(trim($_POST['time'] ?? ''));

if (!empty($name) && !empty($date) && !empty($time)) {

    $reference = "VC" . date("YmdHis");

    $data =
        "Reference: " . $reference . "\n" .
        "Date Created: " . date("Y-m-d H:i:s") . "\n" .
        "Patient: " . $name . "\n" .
        "Appointment Date: " . $date . "\n" .
        "Appointment Time: " . $time . "\n" .
        "----------------------------------------\n";

    file_put_contents(
        "appointments.txt",
        $data,
        FILE_APPEND
    );
?>

    <section class="success-card">

        <h1>
            Appointment Confirmed
        </h1>

        <p>
            Thank you,
            <strong><?php echo $name; ?></strong>.
        </p>

        <p>
            Your appointment request has been successfully recorded.
        </p>

        <h2>
            <?php echo $reference; ?>
        </h2>

        <p>
            <strong>Appointment Date:</strong>
            <?php echo $date; ?>
        </p>

        <p>
            <strong>Appointment Time:</strong>
            <?php echo $time; ?>
        </p>

        <a
            href="index.php"
            class="btn">

            Return Home

        </a>

    </section>

<?php

} else {

?>

    <section class="success-card">

        <h1>
            Invalid Appointment Request
        </h1>

        <p>
            Please complete the appointment booking form
            before accessing this page.
        </p>

        <a
            href="contact.php"
            class="btn">

            Back to Contact Page

        </a>

    </section>

<?php

}

?>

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

    <p>

        &copy; <?php echo date("Y"); ?>

        VaalCare Surgery & Clinic.
        All rights reserved.

    </p>

</footer>

</body>

</html>