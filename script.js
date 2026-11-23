document.addEventListener("DOMContentLoaded", () => {

    const menuButton =
    document.getElementById("menuButton");

    const mainNav =
    document.getElementById("mainNav");

    if(menuButton && mainNav){

        menuButton.addEventListener("click", () => {

            mainNav.classList.toggle("show");

        });

    }

    const darkModeButton =
    document.getElementById("darkModeBtn");

    if(darkModeButton){

        const darkModeState =
        localStorage.getItem("darkMode");

        if(darkModeState === "enabled"){

            document.body.classList.add("dark");

        }

        darkModeButton.addEventListener("click", () => {

            document.body.classList.toggle("dark");

            if(document.body.classList.contains("dark")){

                localStorage.setItem(
                "darkMode",
                "enabled"
                );

            }else{

                localStorage.setItem(
                "darkMode",
                "disabled"
                );

            }

        });

    }

    const hoursButton =
    document.getElementById("hoursButton");

    if(hoursButton){

        hoursButton.addEventListener("click", () => {

            const hoursTable =
            document.getElementById("hoursTable");

            if(hoursTable){

                if(
                    hoursTable.style.display === "none" ||
                    hoursTable.style.display === ""
                ){

                    hoursTable.style.display = "block";

                }else{

                    hoursTable.style.display = "none";

                }

            }

        });

    }

    const serviceSearch =
    document.getElementById("serviceSearch");

    if(serviceSearch){

        serviceSearch.addEventListener("keyup", () => {

            const value =
            serviceSearch.value.toLowerCase();

            const cards =
            document.querySelectorAll(".card");

            cards.forEach(card => {

                const text =
                card.textContent.toLowerCase();

                if(text.includes(value)){

                    card.style.display = "";

                }else{

                    card.style.display = "none";

                }

            });

        });

    }

    const languageSelector =
    document.getElementById("languageSelector");

    const translations = {

        en: {

            navHome:
            "Home",

            navAbout:
            "About Us",

            navContact:
            "Contact Us",

            heroTitle:
            "VaalCare Surgery & Clinic",

            heroText:
            "Professional healthcare services, appointment booking and patient support.",

            appointmentButton:
            "Book Appointment",

            servicesTitle:
            "Our Services",

            service1Title:
            "General Consultations",

            service1Text:
            "Information about routine health concerns and medical consultations.",

            service2Title:
            "Preventative Care",

            service2Text:
            "Health screenings and wellness support.",

            service3Title:
            "Minor Procedures",

            service3Text:
            "Outpatient procedures and wound care.",

            aboutTitle:
            "About VaalCare Surgery & Clinic",

            contactTitle:
            "Contact & Location",

            operatingHoursTitle:
            "Operating Hours",

            enquiryTitle:
            "General Enquiry",

            appointmentTitle:
            "Book An Appointment",

            darkModeBtn:
            "Dark Mode",

            developerFooter:
            "Designed and Developed by Mohale Thabo Maphale"

        },

        af: {

            navHome:
            "Tuis",

            navAbout:
            "Oor Ons",

            navContact:
            "Kontak Ons",

            heroTitle:
            "VaalCare Chirurgie en Kliniek",

            heroText:
            "Professionele gesondheidsorg, afspraakbesprekings en pasiëntondersteuning.",

            appointmentButton:
            "Bespreek Afspraak",

            servicesTitle:
            "Ons Dienste",

            service1Title:
            "Algemene Konsultasies",

            service1Text:
            "Inligting oor algemene gesondheidskwessies en mediese konsultasies.",

            service2Title:
            "Voorkomende Sorg",

            service2Text:
            "Gesondheidsondersoeke en welstandsondersteuning.",

            service3Title:
            "Klein Prosedures",

            service3Text:
            "Buitepasiëntprosedures en wondversorging.",

            aboutTitle:
            "Oor VaalCare Chirurgie en Kliniek",

            contactTitle:
            "Kontak en Ligging",

            operatingHoursTitle:
            "Besigheidsure",

            enquiryTitle:
            "Algemene Navraag",

            appointmentTitle:
            "Bespreek 'n Afspraak",

            darkModeBtn:
            "Donker Modus",

            developerFooter:
            "Ontwerp en Ontwikkel deur Mohale Thabo Maphale"

        },

        zu: {

            navHome:
            "Ikhaya",

            navAbout:
            "Ngathi",

            navContact:
            "Xhumana Nathi",

            heroTitle:
            "IVaalCare Surgery & Clinic",

            heroText:
            "Izinsiza zezempilo ezisezingeni eliphezulu kanye nokwesekwa kweziguli.",

            appointmentButton:
            "Bhukha I-Appointment",

            servicesTitle:
            "Izinsiza Zethu",

            service1Title:
            "Ukubonisana Okujwayelekile",

            service1Text:
            "Ulwazi ngezinkinga zezempilo ezijwayelekile kanye nokubonisana nodokotela.",

            service2Title:
            "Ukuvimbela Izifo",

            service2Text:
            "Ukuhlolwa kwezempilo nokwesekwa kwenhlalakahle.",

            service3Title:
            "Izinqubo Ezincane",

            service3Text:
            "Izinqubo zangaphandle kanye nokunakekelwa kwezilonda.",

            aboutTitle:
            "Mayelana neVaalCare Surgery & Clinic",

            contactTitle:
            "Xhumana Nathi Nendawo",

            operatingHoursTitle:
            "Amahora Okusebenza",

            enquiryTitle:
            "Umbuzo Ojwayelekile",

            appointmentTitle:
            "Bhukha I-Appointment",

            darkModeBtn:
            "Imodi Emnyama",

            developerFooter:
            "Yaklanywa futhi Yathuthukiswa ngu Mohale Thabo Maphale"

        }

    };

    if(languageSelector){

        function applyLanguage(lang){

            const t =
            translations[lang];

            Object.keys(t).forEach(id => {

                const element =
                document.getElementById(id);

                if(element){

                    element.textContent =
                    t[id];

                }

            });

            localStorage.setItem(
            "language",
            lang
            );

        }

        const savedLanguage =
        localStorage.getItem("language") || "en";

        languageSelector.value =
        savedLanguage;

        applyLanguage(savedLanguage);

        languageSelector.addEventListener(
            "change",
            () => {

                applyLanguage(
                languageSelector.value
                );

            }
        );

    }

});