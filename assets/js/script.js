/* =====================================================
   CAMPUSLAB — script.js
   One file for both pages (index + registration).
   Every feature checks that its elements exist first,
   so nothing breaks on the page that doesn't have them.
   Requires Bootstrap's JS bundle (already on both pages).
===================================================== */

document.addEventListener("DOMContentLoaded", () => {

    /* -------------------------------------------------
       CONFIG
    ------------------------------------------------- */

    const UNIVERSITY_ADDRESS =
        "Nouvelle Ville Ali Mendjeli, Boîte Postale 67A, " +
        "Constantine 25016, Constantine, Algeria";


    /* -------------------------------------------------
       "COMING SOON" POPUP (Bootstrap modal, built on demand)
    ------------------------------------------------- */

    function showComingSoon(
        title = "Coming soon",
        message = "This feature is not available yet. Please check back later."
    ) {
        let modalEl = document.getElementById("comingSoonModal");

        // Build the modal once, reuse it afterwards
        if (!modalEl) {
            modalEl = document.createElement("div");
            modalEl.className = "modal fade";
            modalEl.id = "comingSoonModal";
            modalEl.tabIndex = -1;
            modalEl.setAttribute("aria-labelledby", "comingSoonTitle");
            modalEl.setAttribute("aria-hidden", "true");
            modalEl.innerHTML = `
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="comingSoonTitle"></h5>
                            <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0" id="comingSoonMessage"></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary"
                                    data-bs-dismiss="modal">Got it</button>
                        </div>
                    </div>
                </div>`;
            document.body.appendChild(modalEl);
        }

        modalEl.querySelector("#comingSoonTitle").textContent = title;
        modalEl.querySelector("#comingSoonMessage").textContent = message;

        // Fallback if Bootstrap failed to load
        if (typeof bootstrap === "undefined") {
            alert(title + "\n\n" + message);
            return;
        }
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }


    /* -------------------------------------------------
       PLACEHOLDER LINKS (href="#")
       Download program, view all speakers, view more photos,
       social links, terms of use...
    ------------------------------------------------- */

    document.querySelectorAll('a[href="#"]').forEach(link => {
        if (link.classList.contains("venue-button")) return; // handled below

        link.addEventListener("click", event => {
            event.preventDefault();
            showComingSoon();
        });
    });


    /* -------------------------------------------------
       GET DIRECTIONS → Google Maps
    ------------------------------------------------- */

    const directionsBtn = document.querySelector(".venue-button");

    if (directionsBtn) {
        directionsBtn.href =
            "https://www.google.com/maps/search/?api=1&query=" +
            encodeURIComponent(UNIVERSITY_ADDRESS);
        directionsBtn.target = "_blank";
        directionsBtn.rel = "noopener noreferrer";
    }


    /* -------------------------------------------------
       NAVBAR: close mobile menu after clicking a link
    ------------------------------------------------- */

    const navCollapse = document.getElementById("mainNavbar");

    if (navCollapse && typeof bootstrap !== "undefined") {
        navCollapse.querySelectorAll(".nav-link").forEach(link => {
            link.addEventListener("click", () => {
                if (navCollapse.classList.contains("show")) {
                    bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                }
            });
        });
    }


    /* -------------------------------------------------
       NAVBAR: highlight the link of the section in view
    ------------------------------------------------- */

    const navLinks = document.querySelectorAll('.navbar-nav .nav-link[href^="#"]');

    if (navLinks.length && "IntersectionObserver" in window) {
        const sections = [...navLinks]
            .map(link => document.querySelector(link.getAttribute("href")))
            .filter(Boolean);

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                navLinks.forEach(link => {
                    link.classList.toggle(
                        "active",
                        link.getAttribute("href") === "#" + entry.target.id
                    );
                });
            });
        }, { rootMargin: "-40% 0px -55% 0px" });

        sections.forEach(section => observer.observe(section));
    }


    /* -------------------------------------------------
       PROGRAM: day selector
       Day 1 comes from the HTML. Days 2 and 3 are PLACEHOLDERS
       defined below — replace them when the real program is ready.
       Fields: start, end, type, title, text, and either
       location or speaker. Add "keynote: true" to highlight one.
    ------------------------------------------------- */

    const PLACEHOLDER_PROGRAM = {
        2: [
            { start: "09:00 AM", end: "09:30 AM", type: "OPENING",
              title: "Welcome Coffee",
              text: "Networking and refreshments before the second day begins.",
              location: "Main Conference Hall" },
            { start: "09:30 AM", end: "10:30 AM", type: "KEYNOTE SESSION",
              title: "Keynote Presentation (to be announced)",
              text: "Details of the keynote will be published soon.",
              speaker: "Speaker to be announced", keynote: true },
            { start: "10:30 AM", end: "12:00 PM", type: "RESEARCH SESSION",
              title: "Research Presentations",
              text: "Researchers present their latest work. Full list to come.",
              location: "Conference Room A" },
            { start: "12:00 PM", end: "01:00 PM", type: "BREAK",
              title: "Lunch & Networking",
              text: "An opportunity to connect with other participants.",
              location: "Conference Lounge" },
            { start: "01:00 PM", end: "03:00 PM", type: "WORKSHOP",
              title: "Workshop (to be announced)",
              text: "Workshop topic and details will be announced soon.",
              location: "Conference Room B" }
        ],
        3: [
            { start: "09:00 AM", end: "09:30 AM", type: "OPENING",
              title: "Welcome Coffee",
              text: "Networking and refreshments before the final day begins.",
              location: "Main Conference Hall" },
            { start: "09:30 AM", end: "11:00 AM", type: "RESEARCH SESSION",
              title: "Research Presentations",
              text: "Final round of research talks. Full list to come.",
              location: "Conference Room A" },
            { start: "11:00 AM", end: "12:00 PM", type: "PANEL",
              title: "Panel Discussion (to be announced)",
              text: "Topic and panelists will be announced soon.",
              location: "Main Conference Hall" },
            { start: "12:00 PM", end: "01:00 PM", type: "BREAK",
              title: "Lunch & Networking",
              text: "An opportunity to connect with other participants.",
              location: "Conference Lounge" },
            { start: "01:00 PM", end: "02:30 PM", type: "CLOSING",
              title: "Closing Session",
              text: "Closing remarks and conference wrap-up.",
              location: "Main Conference Hall", keynote: true }
        ]
    };

    function renderSession(item) {
        const meta = item.speaker
            ? `<span class="session-speaker">${item.speaker}</span>`
            : `<span class="session-location">${item.location}</span>`;

        return `
            <div class="schedule-item${item.keynote ? " keynote-session" : ""}">
                <div class="schedule-time">
                    ${item.start}
                    <span>${item.end}</span>
                </div>
                <div class="schedule-content">
                    <span class="session-type">${item.type}</span>
                    <h3>${item.title}</h3>
                    <p>${item.text}</p>
                    ${meta}
                </div>
            </div>`;
    }

    const dayButtons = document.querySelectorAll(".program-day");
    const scheduleList = document.querySelector(".schedule-list");

    if (dayButtons.length && scheduleList) {
        const dayOneHTML = scheduleList.innerHTML;

        dayButtons.forEach((button, index) => {
            button.addEventListener("click", () => {
                dayButtons.forEach(b => b.classList.remove("active"));
                button.classList.add("active");

                const day = index + 1;

                scheduleList.innerHTML = day === 1
                    ? dayOneHTML
                    : (PLACEHOLDER_PROGRAM[day] || []).map(renderSession).join("");
            });
        });
    }


    /* -------------------------------------------------
       CONTACT FORM (index page)
       The browser has already validated the fields when
       this event fires.
    ------------------------------------------------- */

    const contactForm = document.getElementById("contactForm");

    if (contactForm) {
        contactForm.addEventListener("submit", event => {
            event.preventDefault();
            showComingSoon(
                "Coming soon",
                "Sending messages from the website is not available yet. " +
                "Please contact us by email in the meantime."
            );
        });
    }


    /* -------------------------------------------------
       REGISTRATION PAGE
    ------------------------------------------------- */

    const registrationForm = document.getElementById("registrationForm");

    if (registrationForm) {

        /* Student category → show + require the certificate field */
        const categorySelect = document.getElementById("category");
        const certificateInput = document.getElementById("certificate");
        const certificateBlock = certificateInput
            ? certificateInput.closest(".col-12")
            : null;

        function updateCertificateField() {
            if (!categorySelect || !certificateBlock) return;

            const isStudent = categorySelect.value === "student";

            certificateBlock.classList.toggle("d-none", !isStudent);
            certificateInput.required = isStudent;

            if (!isStudent) certificateInput.value = "";
        }

        if (categorySelect && certificateBlock) {
            updateCertificateField(); // hidden until "Student" is chosen
            categorySelect.addEventListener("change", updateCertificateField);
        }


        /* Phone: only digits, +, spaces, dashes, parentheses */
        const phoneInput = document.getElementById("phone");

        if (phoneInput) {
            phoneInput.addEventListener("input", () => {
                phoneInput.value = phoneInput.value.replace(/[^\d+\s()-]/g, "");
            });
        }

        registrationForm.addEventListener("submit", function (event) {

    if (!registrationForm.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }

    registrationForm.classList.add("was-validated");

});


        /* Certificate: check file type and size (max 5 MB) */
        if (certificateInput) {
            certificateInput.addEventListener("change", () => {
                const file = certificateInput.files[0];
                if (!file) return;

                const allowed = ["application/pdf", "image/jpeg", "image/png"];
                const maxSize = 5 * 1024 * 1024;

                if (!allowed.includes(file.type) || file.size > maxSize) {
                    certificateInput.value = "";
                    showComingSoon(
                        "Invalid file",
                        "Please upload a PDF, JPG or PNG file of up to 5 MB."
                    );
                }
            });
        }
        document.addEventListener("DOMContentLoaded", () => {

    const boxes = document.querySelectorAll(".session-check");
    if (!boxes.length) return;

    const picker  = document.getElementById("sessions");
    const counter = document.getElementById("sessionCount");
    const errorEl = document.getElementById("sessionsError");
    const form    = boxes[0].closest("form");

    const MESSAGE = "Please select at least one session.";

    const selectedCount = () =>
        [...boxes].filter(box => box.checked).length;

    function update() {
        const n = selectedCount();

        if (counter) {
            counter.hidden = false;
            counter.textContent =
                n === 0 ? "No session selected yet"
                        : n + (n === 1 ? " session selected" : " sessions selected");
        }

        // Once something is chosen, clear the error
        if (n > 0 && errorEl) {
            errorEl.hidden = true;
            picker.classList.remove("is-invalid");
        }
    }

    boxes.forEach(box => box.addEventListener("change", update));
    update();

    // Runs first (capture) so it also blocks any other submit handler
    form.addEventListener("submit", event => {
        if (selectedCount() > 0) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        errorEl.textContent = MESSAGE;
        errorEl.hidden = false;
        picker.classList.add("is-invalid");

        picker.scrollIntoView({ behavior: "smooth", block: "center" });
        boxes[0].focus({ preventScroll: true });
    }, true);

});


        /* Register button → validate, then show the popup */
        function handleRegistration() {
            if (!registrationForm.checkValidity()) {
                registrationForm.reportValidity(); // shows the browser's messages
                return;
            }

            /*showComingSoon(
                "Registration coming soon",
                "Online registration is not available yet. " +
                "Your information has not been saved. " +
                "Please check back for availability updates."
            );*/
        }

        /*const registerBtn = registrationForm.querySelector(".registration-submit button");

        if (registerBtn) registerBtn.addEventListener("click", handleRegistration);

        registrationForm.addEventListener("submit", event => {
            event.preventDefault();
            handleRegistration();
        });*/
    }

});