// Wait for DOM before attaching listeners.
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.querySelector(".main-navbar");
    const siteHeader = document.querySelector(".site-header-fixed");
    // NOTE: reveal-on-scroll elements can be added dynamically (departments),
    // so we query them inside revealOnScroll instead of caching once.
    const contactForm = document.getElementById("contactForm");
    const admissionsSection = document.getElementById("admissions");
    const newsContainer = document.getElementById("newsContainer");
    const aboutDynamicContainer = document.getElementById("aboutDynamicContainer");
    const eventsPostsContainer = document.getElementById("eventsPostsContainer");
    const testimonialsContainer = document.getElementById("testimonialsContainer");
    const staffContainer = document.getElementById("staffContainer");
    const departmentsContainer = document.getElementById("departmentsContainer");
    const heroTitle = document.getElementById("heroTitle");
    const heroSubtitle = document.getElementById("heroSubtitle");
    const heroButton = document.getElementById("heroButton");
    const heroBgImage = document.getElementById("heroBgImage");
    const aboutMainTitle = document.getElementById("aboutMainTitle");
    const aboutMainBody = document.getElementById("aboutMainBody");
    const aboutVideoFrame = document.getElementById("aboutVideoFrame");
    const leaderTitle = document.getElementById("leaderTitle");
    const leaderName = document.getElementById("leaderName");
    const leaderBio = document.getElementById("leaderBio");
    const leaderImage = document.getElementById("leaderImage");
    const newsModalEl = document.getElementById("newsModal");
    const staffModalEl = document.getElementById("staffModal");
    const aboutModalEl = document.getElementById("aboutModal");
    const testimonialModalEl = document.getElementById("testimonialModal");
    const bs = window.bootstrap;
    const canUseModal = !!(bs && bs.Modal);
    const newsModal = canUseModal && newsModalEl ? new bs.Modal(newsModalEl) : null;
    const staffModal = canUseModal && staffModalEl ? new bs.Modal(staffModalEl) : null;
    const aboutModal = canUseModal && aboutModalEl ? new bs.Modal(aboutModalEl) : null;
    const testimonialModal = canUseModal && testimonialModalEl ? new bs.Modal(testimonialModalEl) : null;

    const escapeHtml = (value) =>
        String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");

    // Change navbar background after user scrolls down.
    function handleNavbarScroll() {
        if (window.scrollY > 30) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }

    // Reveal course cards when they come into viewport.
    function revealOnScroll() {
        const triggerBottom = window.innerHeight * 0.9;
        document.querySelectorAll(".reveal-on-scroll").forEach((item) => {
            const itemTop = item.getBoundingClientRect().top;
            if (itemTop < triggerBottom) {
                item.classList.add("active");
            }
        });
    }

    // Highlight the nav-link that matches the section currently in view.
    const navLinks = document.querySelectorAll(".main-navbar .nav-link[href^='#']");
    const spySections = Array.from(navLinks)
        .map((link) => document.getElementById(link.getAttribute("href").slice(1)))
        .filter(Boolean);

    function handleScrollSpy() {
        const scrollPos = window.scrollY + (siteHeader ? siteHeader.offsetHeight : navbar.offsetHeight) + 40;
        let activeId = null;
        spySections.forEach((section) => {
            if (section.offsetTop <= scrollPos) {
                activeId = section.id;
            }
        });
        navLinks.forEach((link) => {
            link.classList.toggle("active", link.getAttribute("href") === `#${activeId}`);
        });
    }

    window.addEventListener("scroll", handleNavbarScroll);
    window.addEventListener("scroll", revealOnScroll);
    window.addEventListener("scroll", handleScrollSpy);

    // Show feedback alert after PHP redirects with status query param.
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get("status");
    if (contactForm && (status === "success" || status === "error")) {
        const alertType = status === "success" ? "success" : "danger";
        const message =
            status === "success"
                ? "Your message has been sent successfully."
                : "Something went wrong while sending your message.";

        const alert = document.createElement("div");
        alert.className = `alert alert-${alertType} mt-3`;
        alert.textContent = message;
        contactForm.prepend(alert);
    }

    const applyStatus = urlParams.get("apply");
    if (admissionsSection && (applyStatus === "success" || applyStatus === "error")) {
        const alert = document.createElement("div");
        alert.className = `alert alert-${applyStatus === "success" ? "success" : "danger"} mt-3`;
        alert.textContent =
            applyStatus === "success"
                ? "Your application has been submitted successfully."
                : "Failed to submit application. Please try again.";
        admissionsSection.querySelector(".container").prepend(alert);
    }

    async function loadNews() {
        if (!newsContainer) {
            return;
        }

        try {
            const response = await fetch("news-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load news");
            }

            let newsItems = await response.json();
            if (!Array.isArray(newsItems)) {
                newsItems = [];
            }
            if (newsItems.length < 5) {
                try {
                    const fbRes = await fetch("facebook-news-feed.php");
                    if (fbRes.ok) {
                        const fbItems = await fbRes.json();
                        if (Array.isArray(fbItems) && fbItems.length > 0) {
                            newsItems = [...newsItems, ...fbItems].slice(0, 12);
                        }
                    }
                } catch (e) {
                    // ignore facebook feed errors
                }
            }
            if (newsItems.length === 0) {
                newsContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">No news published yet.</div>
                    </div>
                `;
                return;
            }

            newsContainer.innerHTML = newsItems
                .map((item) => {
                    const imageHtml = item.image_path
                        ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top news-image" alt="${escapeHtml(item.title)}">`
                        : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100 news-card" role="button"
                                data-news-title="${escapeHtml(item.title)}"
                                data-news-date="${escapeHtml(item.created_at)}"
                                data-news-body="${escapeHtml(item.body)}"
                                data-news-image="${escapeHtml(item.image_path || "")}"
                                data-news-url="${escapeHtml(item.post_url || "")}">
                                ${imageHtml}
                                <div class="card-body">
                                    <h5 class="card-title">${escapeHtml(item.title)}</h5>
                                    <p class="text-muted small mb-2">${escapeHtml(item.created_at)}</p>
                                    <p class="card-text mb-0 news-content">${escapeHtml(item.body)}</p>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        } catch (error) {
            newsContainer.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-danger mb-0">Unable to load news right now.</div>
                </div>
            `;
        }
    }

    async function loadHomeSettings() {
        try {
            const response = await fetch("home-settings-feed.php");
            if (!response.ok) {
                return;
            }
            const settings = await response.json();
            if (!settings) {
                return;
            }

            if (heroTitle && settings.hero_title) heroTitle.textContent = settings.hero_title;
            if (heroSubtitle && settings.hero_subtitle) heroSubtitle.textContent = settings.hero_subtitle;
            if (heroButton && settings.hero_button_text) heroButton.textContent = settings.hero_button_text;
            if (heroButton && settings.hero_button_link) heroButton.setAttribute("href", settings.hero_button_link);
            if (heroBgImage && settings.hero_image_path) heroBgImage.setAttribute("src", settings.hero_image_path);
            if (aboutMainTitle && settings.about_title) aboutMainTitle.textContent = settings.about_title;
            if (aboutMainBody && settings.about_body) aboutMainBody.textContent = settings.about_body;
            if (aboutVideoFrame && settings.about_video_url) {
                aboutVideoFrame.setAttribute("src", settings.about_video_url);
            }
            if (leaderName && settings.leader_name) leaderName.textContent = settings.leader_name;
            if (leaderTitle && settings.leader_title) leaderTitle.textContent = settings.leader_title;
            if (leaderBio && settings.leader_bio) leaderBio.textContent = settings.leader_bio;
            if (leaderImage && settings.leader_image_path) leaderImage.setAttribute("src", settings.leader_image_path);
        } catch (e) {
            // keep defaults on fetch error
        }
    }

    async function loadAboutPosts() {
        if (!aboutDynamicContainer) {
            return;
        }

        try {
            const response = await fetch("about-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load about posts");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                aboutDynamicContainer.innerHTML = "";
                return;
            }

            aboutDynamicContainer.innerHTML = items
                .map((item) => {
                    const imageHtml = item.image_path
                        ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top" alt="${escapeHtml(item.title)}" style="height: 200px; object-fit: cover;">`
                        : "";
                    const videoHtml = item.video_url
                        ? `<a class="btn btn-outline-primary btn-sm mt-2" href="${escapeHtml(item.video_url)}" target="_blank" rel="noopener">Watch video</a>`
                        : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100 about-card" role="button"
                                data-about-title="${escapeHtml(item.title)}"
                                data-about-date="${escapeHtml(item.created_at)}"
                                data-about-body="${escapeHtml(item.body)}"
                                data-about-image="${escapeHtml(item.image_path || "")}">
                                ${imageHtml}
                                <div class="card-body">
                                    <h5 class="card-title">${escapeHtml(item.title)}</h5>
                                    <p class="text-muted small mb-2">${escapeHtml(item.created_at)}</p>
                                    <p class="card-text mb-0 about-card-text">${escapeHtml(item.body)}</p>
                                    ${videoHtml ? `<div class="mt-2">${videoHtml}</div>` : ""}
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        } catch (e) {
            aboutDynamicContainer.innerHTML = "";
        }
    }

    async function loadEventPosts() {
        if (!eventsPostsContainer) {
            return;
        }

        try {
            const response = await fetch("events-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load event posts");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                eventsPostsContainer.innerHTML = "";
                return;
            }

            eventsPostsContainer.innerHTML = items
                .map((item) => {
                    const imageHtml = item.image_path
                        ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top" alt="${escapeHtml(item.title)}" style="height: 220px; object-fit: cover;">`
                        : "";
                    const videoHtml = item.video_url
                        ? `<a class="btn btn-outline-primary btn-sm mt-2" href="${escapeHtml(item.video_url)}" target="_blank" rel="noopener">Watch video</a>`
                        : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100">
                                ${imageHtml}
                                <div class="card-body">
                                    <h5 class="card-title">${escapeHtml(item.title)}</h5>
                                    <p class="text-muted small mb-2">${escapeHtml(item.created_at)}</p>
                                    <p class="card-text mb-0">${escapeHtml(item.body)}</p>
                                    ${videoHtml}
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        } catch (e) {
            eventsPostsContainer.innerHTML = "";
        }
    }

    async function loadTestimonials() {
        if (!testimonialsContainer) {
            return;
        }
        try {
            const response = await fetch("testimonials-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load testimonials");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                testimonialsContainer.innerHTML = `
                    <div class="col-12"><div class="alert alert-secondary mb-0">No testimonials yet.</div></div>
                `;
                return;
            }
            testimonialsContainer.innerHTML = items
                .map((item) => {
                    const imageHtml = item.image_path
                        ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top testimonial-image" alt="${escapeHtml(item.student_name)}">`
                        : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card border-0 shadow-sm h-100 testimonial-card" role="button"
                                data-testimonial-name="${escapeHtml(item.student_name)}"
                                data-testimonial-rank="${escapeHtml(item.rank_text || "")}"
                                data-testimonial-body="${escapeHtml(item.testimonial_text)}"
                                data-testimonial-image="${escapeHtml(item.image_path || "")}">
                                ${imageHtml}
                                <div class="card-body p-4">
                                    <h6 class="mb-1 fw-bold">${escapeHtml(item.student_name)}</h6>
                                    <small class="text-muted d-block mb-2">${escapeHtml(item.rank_text || "")}</small>
                                    <p class="mb-0">${escapeHtml(item.testimonial_text)}</p>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        } catch (e) {
            testimonialsContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load testimonials now.</div></div>
            `;
        }
    }

    async function loadStaff() {
        if (!staffContainer) {
            return;
        }
        try {
            const response = await fetch("staff-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load staff");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                staffContainer.innerHTML = `
                    <div class="col-12"><div class="alert alert-secondary mb-0">No staff data yet.</div></div>
                `;
                return;
            }
            staffContainer.innerHTML = items
                .map((item) => {
                    const imageHtml = item.image_path
                        ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top staff-photo" alt="${escapeHtml(item.full_name)}">`
                        : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card border-0 shadow-sm h-100 staff-card" role="button"
                                data-staff-name="${escapeHtml(item.full_name)}"
                                data-staff-role="${escapeHtml(item.specialization)}"
                                data-staff-image="${escapeHtml(item.image_path || "")}">
                                ${imageHtml}
                                <div class="card-body p-3">
                                    <h6 class="mb-1 fw-bold">${escapeHtml(item.full_name)}</h6>
                                    <small class="text-muted">${escapeHtml(item.specialization)}</small>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        } catch (e) {
            staffContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load staff now.</div></div>
            `;
        }
    }

    async function loadDepartments() {
        if (!departmentsContainer) {
            return;
        }
        try {
            const response = await fetch("departments-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load departments");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                departmentsContainer.innerHTML = `
                    <div class="col-12"><div class="alert alert-secondary mb-0">No departments yet.</div></div>
                `;
                return;
            }
            departmentsContainer.innerHTML = items
                .map((item) => {
                    const icon = item.icon_class ? `<i class="${escapeHtml(item.icon_class)} fs-1 mb-3 d-block"></i>` : `<i class="bi bi-building fs-1 mb-3 d-block"></i>`;
                    const imageHtml = item.image_path ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top dept-image" alt="${escapeHtml(item.name)}">` : "";
                    const faculties = Array.isArray(item.faculties) ? item.faculties : [];
                    const listHtml = faculties.length
                        ? `<ul class="department-list mb-0">${faculties.map((f) => `<li>${escapeHtml(f)}</li>`).join("")}</ul>`
                        : `<div class="text-muted small">No faculties added yet.</div>`;
                    const collapseId = `dept_${escapeHtml(item.id)}`;
                    return `
                        <div class="col-12 col-md-6 col-lg-3 reveal-on-scroll">
                            <div class="dept-card card border-0 shadow-sm h-100">
                                ${imageHtml}
                                <div class="card-body text-center p-4">
                                    ${item.image_path ? "" : icon}
                                    <h5 class="fw-bold mb-2">${escapeHtml(item.name)}</h5>
                                    <button class="btn btn-outline-primary btn-sm fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}">
                                        View Faculties
                                    </button>
                                    <div class="collapse mt-3 text-start" id="${collapseId}">
                                        ${listHtml}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            // Ensure newly injected cards can reveal
            revealOnScroll();
        } catch (e) {
            departmentsContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load departments now.</div></div>
            `;
        }
    }

    // Trigger once on initial page load.
    handleNavbarScroll();
    revealOnScroll();
    handleScrollSpy();
    loadNews();
    loadHomeSettings();
    loadAboutPosts();
    loadEventPosts();
    loadTestimonials();
    loadStaff();
    loadDepartments();

    document.addEventListener("click", (event) => {
        const newsCard = event.target.closest(".news-card");
        if (newsCard && newsModal) {
            const title = newsCard.getAttribute("data-news-title") || "News";
            const date = newsCard.getAttribute("data-news-date") || "";
            const body = newsCard.getAttribute("data-news-body") || "";
            const image = newsCard.getAttribute("data-news-image") || "";

            document.getElementById("newsModalTitle").textContent = title;
            document.getElementById("newsModalDate").textContent = date;
            document.getElementById("newsModalBody").textContent = body;
            const imgEl = document.getElementById("newsModalImage");
            if (image) {
                imgEl.src = image;
                imgEl.classList.remove("d-none");
            } else {
                imgEl.classList.add("d-none");
            }
            newsModal.show();
            return;
        }

        const staffCard = event.target.closest(".staff-card");
        if (staffCard && staffModal) {
            const name = staffCard.getAttribute("data-staff-name") || "Teacher / Staff";
            const role = staffCard.getAttribute("data-staff-role") || "";
            const image = staffCard.getAttribute("data-staff-image") || "";
            document.getElementById("staffModalTitle").textContent = name;
            document.getElementById("staffModalRole").textContent = role;
            const imgEl = document.getElementById("staffModalImage");
            if (image) {
                imgEl.src = image;
                imgEl.classList.remove("d-none");
            } else {
                imgEl.classList.add("d-none");
            }
            staffModal.show();
            return;
        }

        const aboutCard = event.target.closest(".about-card");
        if (aboutCard && aboutModal) {
            const title = aboutCard.getAttribute("data-about-title") || "About";
            const date = aboutCard.getAttribute("data-about-date") || "";
            const body = aboutCard.getAttribute("data-about-body") || "";
            const image = aboutCard.getAttribute("data-about-image") || "";

            document.getElementById("aboutModalTitle").textContent = title;
            document.getElementById("aboutModalDate").textContent = date;
            document.getElementById("aboutModalBody").textContent = body;
            const imgEl = document.getElementById("aboutModalImage");
            if (image) {
                imgEl.src = image;
                imgEl.classList.remove("d-none");
            } else {
                imgEl.classList.add("d-none");
            }
            aboutModal.show();
            return;
        }

        const testimonialCard = event.target.closest(".testimonial-card");
        if (testimonialCard && testimonialModal) {
            const name = testimonialCard.getAttribute("data-testimonial-name") || "Senior Student";
            const rank = testimonialCard.getAttribute("data-testimonial-rank") || "";
            const body = testimonialCard.getAttribute("data-testimonial-body") || "";
            const image = testimonialCard.getAttribute("data-testimonial-image") || "";
            document.getElementById("testimonialModalTitle").textContent = name;
            document.getElementById("testimonialModalRank").textContent = rank;
            document.getElementById("testimonialModalBody").textContent = body;
            const imgEl = document.getElementById("testimonialModalImage");
            if (image) {
                imgEl.src = image;
                imgEl.classList.remove("d-none");
            } else {
                imgEl.classList.add("d-none");
            }
            testimonialModal.show();
            return;
        }

        // departments use collapse, no modal here
    });
});
