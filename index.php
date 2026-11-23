<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Home | VaalCare Surgery & Clinic</title>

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
                    class="active"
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

    <section class="hero">

        <h1 id="heroTitle">

            VaalCare Surgery & Clinic

        </h1>

        <p id="heroText">

            Professional healthcare services,
            appointment booking and patient support.

        </p>

        <img
        class="hero-image"
        src="images/medical-team.jpeg"
        alt="Healthcare professionals">

        <a
        href="contact.php"
        class="btn"
        id="appointmentButton">

            Book Appointment

        </a>

    </section>

    <section>

        <h2>

            Welcome to VaalCare Surgery & Clinic

        </h2>

        <p class="intro">

            Healthcare that puts people first.
            Explore our services, patient resources
            and appointment booking options.

        </p>

        <img
        class="hero-image"
        src="images/healthcare.svg"
        alt="Healthcare consultation illustration">

    </section>

    <section>

        <h2 id="searchTitle">

            Search Our Services

        </h2>

        <input
        type="text"
        id="serviceSearch"
        placeholder="Search services...">

    </section>

    <section>

        <h2 id="servicesTitle">

            Our Services

        </h2>

        <div class="cards">

            <div class="card">

                <img
                src="images/doctor.jpeg"
                alt="Healthcare consultation">

                <h3 id="service1Title">

                    General Consultations

                </h3>

                <p id="service1Text">

                    Information about routine
                    health concerns and
                    medical consultations.

                </p>

            </div>

            <div class="card">

                <img
                src="images/preventative_care.jpeg"
                alt="Preventative healthcare">

                <h3 id="service2Title">

                    Preventative Care

                </h3>

                <p id="service2Text">

                    Health screenings,
                    wellness support
                    and preventative care.

                </p>

            </div>

            <div class="card">

                <img
                src="images/minor_procedures.jpeg"
                alt="Minor medical procedures">

                <h3 id="service3Title">

                    Minor Procedures

                </h3>

                <p id="service3Text">

                    Outpatient procedures
                    and wound care services.

                </p>

            </div>

        </div>

    </section>

    <section class="stats">

        <div class="stat">

            <h2>5000+</h2>

            <p>

                Patients Assisted

            </p>

        </div>

        <div class="stat">

            <h2>10+</h2>

            <p>

                Years Experience

            </p>

        </div>

        <div class="stat">

            <h2>24/7</h2>

            <p>

                Emergency Support

            </p>

        </div>

    </section>

    <section>

        <h2>

            Patient Care Journey

        </h2>

        <ol>

            <li>
                Contact the clinic.
            </li>

            <li>
                Schedule your appointment.
            </li>

            <li>
                Attend your consultation.
            </li>

            <li>
                Receive professional healthcare support.
            </li>

        </ol>

    </section>

    <section>

        <h2>

            Health Education Videos

        </h2>

        <p>

            Educational resources from
            the World Health Organization.

        </p>

        <div class="video-row">

            <div>

                <h3>

                    Handwashing With Soap And Water

                </h3>

                <iframe
                src="https://www.youtube-nocookie.com/embed/3PmVJQUCm4E"
                title="WHO handwashing guidance"
                loading="lazy"
                allowfullscreen>
                </iframe>

                <p>

                    <a
                    href="https://www.youtube.com/watch?v=3PmVJQUCm4E"
                    target="_blank"
                    rel="noopener">

                        Watch on YouTube

                    </a>

                </p>

            </div>

            <div>

                <h3>

                    What Is Primary Health Care?

                </h3>

                <iframe
                src="https://www.youtube-nocookie.com/embed/_EXy9DTDJu8"
                title="WHO primary health care explainer"
                loading="lazy"
                allowfullscreen>
                </iframe>

                <p>

                    <a
                    href="https://www.youtube.com/watch?v=_EXy9DTDJu8"
                    target="_blank"
                    rel="noopener">

                        Watch on YouTube

                    </a>

                </p>

            </div>

        </div>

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