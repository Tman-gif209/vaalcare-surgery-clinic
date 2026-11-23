<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>About Us | VaalCare Surgery & Clinic</title>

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
                    id="navAbout"
                    class="active">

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

    <section>

        <h1 id="aboutTitle">

            About VaalCare Surgery & Clinic

        </h1>

        <div class="columns">

            <div>

                <p>

                    VaalCare Surgery & Clinic is a healthcare website
                    developed to demonstrate modern web development
                    skills using HTML, CSS, JavaScript and PHP.

                </p>

                <p>

                    The platform provides information about healthcare
                    services, educational resources, appointment booking
                    and patient enquiries through an easy-to-use interface.

                </p>

                <p>

                    The goal is to create a reliable,
                    responsive and professional
                    healthcare web experience.

                </p>

            </div>

            <div>

                <img
                src="images/medical-consultation.jpeg"
                alt="Healthcare consultation">

            </div>

        </div>

    </section>

    <section>

        <h2>

            Our Services

        </h2>

        <div class="cards">

            <div class="card">

                <h3>

                    General Consultations

                </h3>

                <p>

                    Professional medical consultations
                    and healthcare guidance.

                </p>

            </div>

            <div class="card">

                <h3>

                    Preventative Care

                </h3>

                <p>

                    Health screenings,
                    wellness support and
                    preventative healthcare information.

                </p>

            </div>

            <div class="card">

                <h3>

                    Patient Education

                </h3>

                <p>

                    Access educational healthcare
                    resources and awareness information.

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

            Technologies Used

        </h2>

        <ul>

            <li>HTML5</li>

            <li>CSS3</li>

            <li>JavaScript</li>

            <li>PHP</li>

            <li>Responsive Web Design</li>

            <li>Form Processing</li>

            <li>File Handling</li>

        </ul>

    </section>

    <section>

        <h2>

            About The Developer

        </h2>

        <div class="developer-card">

            <h3>

                Mohale Thabo Maphale

            </h3>

            <p>

                Aspiring software developer with
                an interest in web development,
                PHP, JavaScript, databases and
                modern software engineering.

            </p>

            <p>

                This project demonstrates modern
                web development techniques including
                responsive design, PHP form handling,
                multilingual support, JavaScript
                interactivity and mobile-friendly
                user interfaces.

            </p>

            <h3>

                Technical Skills

            </h3>

            <ul>

                <li>HTML5</li>

                <li>CSS3</li>

                <li>JavaScript</li>

                <li>PHP</li>

                <li>MySQL</li>

                <li>Responsive Design</li>

            </ul>

        </div>

    </section>

    <section>

        <h2>

            Health Resources

        </h2>

        <p>

            Learn more through trusted healthcare resources:

        </p>

        <ul>

            <li>

                <a
                href="https://www.who.int/"
                target="_blank"
                rel="noopener">

                    World Health Organization

                </a>

            </li>

            <li>

                <a
                href="https://www.health.gov.za/"
                target="_blank"
                rel="noopener">

                    South African Department of Health

                </a>

            </li>

        </ul>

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