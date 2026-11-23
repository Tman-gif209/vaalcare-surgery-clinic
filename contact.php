<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Contact Us | VaalCare Surgery & Clinic</title>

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
                    id="navContact"
                    class="active">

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

    <section>

        <h1 id="contactTitle">

            Contact & Location

        </h1>

        <img
        class="hero-image"
        src="images/clinic-reception.jpeg"
        alt="Clinic reception">

        <p>

            We'd love to hear from you.
            Contact us using the information below
            or submit an enquiry through our online form.

        </p>

        <p>

            <strong>Address:</strong>

            123 University Way,
            Vanderbijlpark,
            Gauteng,
            1900

        </p>

        <p>

            <strong>Telephone:</strong>

            +27 (0)16 950 9000

        </p>

        <p>

            <strong>Email:</strong>

            info@vaalcare.co.za

        </p>

    </section>

    <section>

        <div class="cards">

            <div class="card">

                <h3>Phone</h3>

                <p>
                    +27 (0)16 950 9000
                </p>

            </div>

            <div class="card">

                <h3>Email</h3>

                <p>
                    info@vaalcare.co.za
                </p>

            </div>

            <div class="card">

                <h3>Location</h3>

                <p>
                    Vanderbijlpark, Gauteng
                </p>

            </div>

        </div>

    </section>

    <section>

        <h2>

            Find Us

        </h2>

        <iframe
        src="https://maps.google.com/maps?q=Vanderbijlpark&t=&z=13&ie=UTF8&iwloc=&output=embed"
        width="100%"
        height="350"
        style="border:0;"
        loading="lazy">

        </iframe>

    </section>

    <section>

        <h2 id="operatingHoursTitle">

            Operating Hours

        </h2>

        <button
        class="btn"
        type="button"
        id="hoursButton">

            Show Operating Hours

        </button>

        <div
        class="table-wrap"
        id="hoursTable"
        style="display:none;">

            <table>

                <tr>

                    <th>Day</th>

                    <th>Opening Time</th>

                    <th>Closing Time</th>

                </tr>

                <tr>

                    <td>Monday - Friday</td>

                    <td>08:00</td>

                    <td>17:00</td>

                </tr>

                <tr>

                    <td>Saturday</td>

                    <td>08:00</td>

                    <td>13:00</td>

                </tr>

                <tr>

                    <td>Sunday</td>

                    <td colspan="2">
                        Closed
                    </td>

                </tr>

            </table>

        </div>

    </section>

    <section>

        <h2 id="enquiryTitle">

            General Enquiry

        </h2>

        <form
        id="enquiryForm"
        action="process_enquiry.php"
        method="post">

            <fieldset>

                <legend>

                    Enquiry Details

                </legend>

                <label for="fullName">
                    Full Name
                </label>

                <input
                type="text"
                id="fullName"
                name="Name"
                required>

                <label for="email">
                    Email Address
                </label>

                <input
                type="email"
                id="email"
                name="Email"
                required>

                <label for="topic">
                    Enquiry Type
                </label>

                <select
                id="topic"
                name="Topic">

                    <option>
                        General Enquiry
                    </option>

                    <option>
                        Services
                    </option>

                    <option>
                        Operating Hours
                    </option>

                    <option>
                        Appointments
                    </option>

                </select>

                <label for="message">
                    Message
                </label>

                <textarea
                id="message"
                name="Message"
                rows="6"
                required>
                </textarea>

                <input
                class="btn"
                type="submit"
                value="Submit Enquiry">

            </fieldset>

        </form>

    </section>

    <section class="booking-section">

        <h2 id="appointmentTitle">

            Book An Appointment

        </h2>

        <img
        class="hero-image"
        src="images/appointment.jpeg"
        alt="Appointment booking">

        <form
        action="appointment.php"
        method="post">

            <label for="name">

                Full Name

            </label>

            <input
            type="text"
            id="name"
            name="name"
            required>

            <label for="date">

                Appointment Date

            </label>

            <input
            type="date"
            id="date"
            name="date"
            required>

            <label for="time">

                Appointment Time

            </label>

            <input
            type="time"
            id="time"
            name="time"
            required>

            <input
            id="appointmentButton"
            type="submit"
            value="Book Appointment"
            class="btn">

        </form>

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

    <p class="social">

        <a
        href="https://www.facebook.com/"
        target="_blank">

            Facebook

        </a>

        <a
        href="https://www.instagram.com/"
        target="_blank">

            Instagram

        </a>

        <a
        href="https://www.linkedin.com/"
        target="_blank">

            LinkedIn

        </a>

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