// Wait for DOM before attaching listeners.
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.querySelector(".main-navbar");
    const siteHeader = document.querySelector(".site-header-fixed");
    // NOTE: reveal-on-scroll elements can be added dynamically (departments),
    // so observeRevealElements() is re-run after they're injected.
    const contactForm = document.getElementById("contactForm");
    const admissionsSection = document.getElementById("admissions");
    const newsContainer = document.getElementById("newsContainer");
    const aboutDynamicContainer = document.getElementById("aboutDynamicContainer");
    const eventsPostsContainer = document.getElementById("eventsPostsContainer");
    const testimonialsContainer = document.getElementById("testimonialsContainer");
    const staffContainer = document.getElementById("staffContainer");
    const departmentsContainer = document.getElementById("departmentsContainer");
    const coursesContainer = document.getElementById("coursesContainer");
    const galleryContainer = document.getElementById("galleryContainer");
    const faqAccordion = document.getElementById("faqAccordion");
    const downloadsContainer = document.getElementById("downloadsContainer");
    const galleryModalEl = document.getElementById("galleryModal");
    const galleryModalImage = document.getElementById("galleryModalImage");
    const galleryModalCaption = document.getElementById("galleryModalCaption");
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
    const topAddress = document.getElementById("topAddress");
    const topEmail = document.getElementById("topEmail");
    const topPhone = document.getElementById("topPhone");
    const topFacebook = document.getElementById("topFacebook");
    const topTwitter = document.getElementById("topTwitter");
    const topInstagram = document.getElementById("topInstagram");
    const footerAboutText = document.getElementById("footerAboutText");
    const footerAddress = document.getElementById("footerAddress");
    const footerEmail = document.getElementById("footerEmail");
    const footerPhone = document.getElementById("footerPhone");
    const footerFacebook = document.getElementById("footerFacebook");
    const footerTwitter = document.getElementById("footerTwitter");
    const footerInstagram = document.getElementById("footerInstagram");
    const footerCopyright = document.getElementById("footerCopyright");
    const aboutModalEl = document.getElementById("aboutModal");
    const bs = window.bootstrap;
    const canUseModal = !!(bs && bs.Modal);
    const aboutModal = canUseModal && aboutModalEl ? new bs.Modal(aboutModalEl) : null;
    const galleryModal = canUseModal && galleryModalEl ? new bs.Modal(galleryModalEl) : null;

    const escapeHtml = (value) =>
        String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");

    const formatNewsDate = (value) => {
        if (!value) return "";
        const parsed = new Date(String(value).replace(" ", "T"));
        if (isNaN(parsed.getTime())) return escapeHtml(value);
        return parsed.toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" });
    };

    // Change navbar background after user scrolls down.
    function handleNavbarScroll() {
        if (window.scrollY > 30) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }

    // Reveal elements (fade/slide/zoom variants) as they enter the viewport.
    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: "0px 0px -60px 0px" }
    );

    function observeRevealElements() {
        document.querySelectorAll(".reveal-on-scroll:not(.active)").forEach((item) => {
            revealObserver.observe(item);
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
        let bestOffset = -Infinity;
        spySections.forEach((section) => {
            if (section.offsetTop <= scrollPos && section.offsetTop > bestOffset) {
                bestOffset = section.offsetTop;
                activeId = section.id;
            }
        });
        navLinks.forEach((link) => {
            link.classList.toggle("active", link.getAttribute("href") === `#${activeId}`);
        });
    }

    window.addEventListener("scroll", handleNavbarScroll);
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
                    const detailUrl = item.id
                        ? `news-details.php?id=${encodeURIComponent(item.id)}`
                        : item.post_url || "";
                    const isExternal = !item.id && !!item.post_url;
                    return `
                        <div class="col-12 col-md-6 col-lg-4 reveal-on-scroll reveal-up">
                            <div class="card border-0 shadow-sm h-100 news-card" role="button"
                                data-news-id="${escapeHtml(item.id || "")}"
                                data-news-url="${escapeHtml(item.post_url || "")}">
                                ${imageHtml}
                                <div class="card-body d-flex flex-column">
                                    <p class="news-meta-date mb-2">${formatNewsDate(item.created_at)}</p>
                                    <h5 class="card-title">${escapeHtml(item.title)}</h5>
                                    <p class="card-text mb-2 news-content">${escapeHtml(item.body)}</p>
                                    <div class="news-footer mt-auto">
                                        ${detailUrl ? `<a href="${escapeHtml(detailUrl)}" class="btn btn-sm btn-outline-primary fw-semibold"${isExternal ? ` target="_blank" rel="noopener"` : ""}>See More</a>` : "<span></span>"}
                                        <span class="news-badge">News</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            observeRevealElements();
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

            if (topAddress && settings.contact_address) topAddress.textContent = settings.contact_address;
            if (footerAddress && settings.contact_address) footerAddress.textContent = settings.contact_address;
            if (settings.contact_email) {
                if (topEmail) {
                    topEmail.textContent = settings.contact_email;
                    topEmail.setAttribute("href", `mailto:${settings.contact_email}`);
                }
                if (footerEmail) {
                    footerEmail.textContent = settings.contact_email;
                    footerEmail.setAttribute("href", `mailto:${settings.contact_email}`);
                }
            }
            if (settings.contact_phone) {
                const telHref = `tel:${settings.contact_phone.replace(/[^+\d]/g, "")}`;
                if (topPhone) {
                    topPhone.textContent = settings.contact_phone;
                    topPhone.setAttribute("href", telHref);
                }
                if (footerPhone) {
                    footerPhone.textContent = settings.contact_phone;
                    footerPhone.setAttribute("href", telHref);
                }
            }
            if (settings.social_facebook) {
                if (topFacebook) topFacebook.setAttribute("href", settings.social_facebook);
                if (footerFacebook) footerFacebook.setAttribute("href", settings.social_facebook);
            }
            if (settings.social_twitter) {
                if (topTwitter) topTwitter.setAttribute("href", settings.social_twitter);
                if (footerTwitter) footerTwitter.setAttribute("href", settings.social_twitter);
            }
            if (settings.social_instagram) {
                if (topInstagram) topInstagram.setAttribute("href", settings.social_instagram);
                if (footerInstagram) footerInstagram.setAttribute("href", settings.social_instagram);
            }
            if (footerAboutText && settings.footer_about_text) footerAboutText.textContent = settings.footer_about_text;
            if (footerCopyright && settings.footer_copyright_text) footerCopyright.innerHTML = settings.footer_copyright_text;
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
                eventsPostsContainer.innerHTML = `
                    <div class="col-12"><div class="alert alert-secondary mb-0">No events yet.</div></div>
                `;
                return;
            }

            eventsPostsContainer.innerHTML = items
                .map((item) => {
                    const imageHtml = item.image_path
                        ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top news-image" alt="${escapeHtml(item.title)}">`
                        : "";
                    const videoHtml = item.video_url
                        ? `<a class="btn btn-sm btn-outline-primary fw-semibold" href="${escapeHtml(item.video_url)}" target="_blank" rel="noopener">Watch Video</a>`
                        : "<span></span>";
                    return `
                        <div class="col-12 col-md-6 col-lg-4 reveal-on-scroll reveal-up">
                            <div class="card border-0 shadow-sm h-100 news-card">
                                ${imageHtml}
                                <div class="card-body d-flex flex-column">
                                    <p class="news-meta-date mb-2">${formatNewsDate(item.created_at)}</p>
                                    <h5 class="card-title">${escapeHtml(item.title)}</h5>
                                    <p class="card-text mb-2 news-content">${escapeHtml(item.body)}</p>
                                    <div class="news-footer mt-auto">
                                        ${videoHtml}
                                        <span class="news-badge">Event</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            observeRevealElements();
        } catch (e) {
            eventsPostsContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load events now.</div></div>
            `;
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
                        <div class="col-12 col-md-6 col-lg-3 reveal-on-scroll reveal-up">
                            <div class="card border-0 shadow-sm h-100 testimonial-card" role="button"
                                data-testimonial-id="${escapeHtml(item.id)}">
                                ${imageHtml}
                                <div class="card-body p-4">
                                    <h6 class="mb-1 fw-bold">${escapeHtml(item.student_name)}</h6>
                                    <small class="text-muted d-block mb-2">${escapeHtml(item.rank_text || "")}</small>
                                    <p class="mb-2">${escapeHtml(item.testimonial_text)}</p>
                                    <a href="testimonial-details.php?id=${encodeURIComponent(item.id)}" class="btn btn-sm btn-outline-primary fw-semibold">See More</a>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            observeRevealElements();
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
                        ? `<img src="${escapeHtml(item.image_path)}" class="staff-photo" alt="${escapeHtml(item.full_name)}">`
                        : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-3 reveal-on-scroll reveal-up">
                            <div class="card border-0 shadow-sm h-100 staff-card" role="button"
                                data-staff-id="${escapeHtml(item.id)}">
                                <div class="staff-photo-wrap">
                                    ${imageHtml}
                                    <div class="staff-photo-overlay">
                                        <i class="bi bi-person-lines-fill"></i>
                                        <span>View Profile</span>
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <h6 class="staff-name mb-1">${escapeHtml(item.full_name)}</h6>
                                    <div class="accent-line mb-2"></div>
                                    <small class="staff-role text-muted d-block mb-2">${escapeHtml(item.specialization)}</small>
                                    <a href="staff-details.php?id=${encodeURIComponent(item.id)}" class="btn btn-sm btn-outline-primary fw-semibold">See More</a>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            observeRevealElements();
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
                    <div class="col-12"><div class="alert alert-secondary mb-0">No faculty yet.</div></div>
                `;
                return;
            }
            departmentsContainer.innerHTML = items
                .map((item) => {
                    const icon = item.icon_class ? `<i class="${escapeHtml(item.icon_class)}"></i>` : `<i class="bi bi-building"></i>`;
                    const imageHtml = item.image_path ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top dept-image" alt="${escapeHtml(item.name)}">` : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-3 reveal-on-scroll reveal-up">
                            <div class="dept-card card border-0 shadow-sm h-100" role="button" data-dept-id="${escapeHtml(item.id)}">
                                ${imageHtml}
                                <div class="card-body text-start p-4 d-flex flex-column">
                                    <span class="dept-category-label mb-2">Faculty</span>
                                    <h5 class="dept-name mb-3">${escapeHtml(item.name)}</h5>
                                    <div class="dept-footer mt-auto">
                                        <a href="department-details.php?id=${encodeURIComponent(item.id)}" class="dept-readmore">
                                            See More <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <div class="dept-icon-badge-sm">${icon}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            // Ensure newly injected cards can reveal
            observeRevealElements();
        } catch (e) {
            departmentsContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load faculty now.</div></div>
            `;
        }
    }

    async function loadCourses() {
        if (!coursesContainer) {
            return;
        }
        try {
            const response = await fetch("courses-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load courses");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                coursesContainer.innerHTML = `
                    <div class="col-12"><div class="alert alert-secondary mb-0">No programs yet.</div></div>
                `;
                return;
            }
            coursesContainer.innerHTML = items
                .map((item) => {
                    const icon = item.icon_class ? `<i class="${escapeHtml(item.icon_class)}"></i>` : `<i class="bi bi-mortarboard"></i>`;
                    const imageHtml = item.image_path ? `<img src="${escapeHtml(item.image_path)}" class="card-img-top dept-image" alt="${escapeHtml(item.title)}">` : "";
                    return `
                        <div class="col-12 col-md-6 col-lg-3 reveal-on-scroll reveal-up">
                            <div class="dept-card card border-0 shadow-sm h-100" role="button" data-course-id="${escapeHtml(item.id)}">
                                ${imageHtml}
                                <div class="card-body text-start p-4 d-flex flex-column">
                                    <span class="dept-category-label mb-2">Program</span>
                                    <h5 class="dept-name mb-2">${escapeHtml(item.title)}</h5>
                                    <p class="text-muted small mb-3">${escapeHtml(item.short_description || "")}</p>
                                    <div class="dept-footer mt-auto">
                                        <a href="course-details.php?id=${encodeURIComponent(item.id)}" class="dept-readmore">
                                            See More <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <div class="dept-icon-badge-sm">${icon}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
            observeRevealElements();
        } catch (e) {
            coursesContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load programs now.</div></div>
            `;
        }
    }

    async function loadGallery() {
        if (!galleryContainer) {
            return;
        }
        try {
            const response = await fetch("gallery-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load gallery");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                galleryContainer.innerHTML = `
                    <div class="col-12"><div class="alert alert-secondary mb-0">No photos yet.</div></div>
                `;
                return;
            }
            galleryContainer.innerHTML = items
                .map((item) => `
                    <div class="col-6 col-md-4 col-lg-3 reveal-on-scroll reveal-up">
                        <div class="gallery-thumb" role="button"
                            data-gallery-image="${escapeHtml(item.image_path)}"
                            data-gallery-caption="${escapeHtml(item.caption || "")}">
                            <img src="${escapeHtml(item.image_path)}" alt="${escapeHtml(item.caption || "Gallery photo")}" loading="lazy">
                        </div>
                    </div>
                `)
                .join("");
            observeRevealElements();
        } catch (e) {
            galleryContainer.innerHTML = `
                <div class="col-12"><div class="alert alert-danger mb-0">Unable to load gallery now.</div></div>
            `;
        }
    }

    async function loadFAQ() {
        if (!faqAccordion) {
            return;
        }
        try {
            const response = await fetch("faq-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load FAQ");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                faqAccordion.innerHTML = `<div class="alert alert-secondary mb-0">No FAQs published yet.</div>`;
                return;
            }
            faqAccordion.innerHTML = items
                .map((item, index) => {
                    const isFirst = index === 0;
                    return `
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading${index}">
                                <button class="accordion-button${isFirst ? "" : " collapsed"}" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse${index}" aria-expanded="${isFirst ? "true" : "false"}" aria-controls="faqCollapse${index}">
                                    ${escapeHtml(item.question)}
                                </button>
                            </h2>
                            <div id="faqCollapse${index}" class="accordion-collapse collapse${isFirst ? " show" : ""}" aria-labelledby="faqHeading${index}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">${escapeHtml(item.answer)}</div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        } catch (e) {
            faqAccordion.innerHTML = `<div class="alert alert-danger mb-0">Unable to load FAQs now.</div>`;
        }
    }

    const downloadIcons = {
        pdf: "bi-file-earmark-pdf-fill text-danger",
        doc: "bi-file-earmark-word-fill text-primary",
        docx: "bi-file-earmark-word-fill text-primary",
        xls: "bi-file-earmark-excel-fill text-success",
        xlsx: "bi-file-earmark-excel-fill text-success",
        ppt: "bi-file-earmark-ppt-fill text-warning",
        pptx: "bi-file-earmark-ppt-fill text-warning",
    };

    async function loadDownloads() {
        if (!downloadsContainer) {
            return;
        }
        try {
            const response = await fetch("downloads-feed.php");
            if (!response.ok) {
                throw new Error("Failed to load downloads");
            }
            const items = await response.json();
            if (!Array.isArray(items) || items.length === 0) {
                downloadsContainer.innerHTML = `<div class="alert alert-secondary mb-0">No documents available yet.</div>`;
                return;
            }
            downloadsContainer.innerHTML = items
                .map((item) => {
                    const iconClass = downloadIcons[(item.file_ext || "").toLowerCase()] || "bi-file-earmark-fill text-muted";
                    return `
                        <a href="${escapeHtml(item.file_path)}" class="list-group-item list-group-item-action d-flex align-items-center gap-3" target="_blank" rel="noopener" download>
                            <i class="bi ${iconClass} fs-3"></i>
                            <span class="flex-grow-1 fw-semibold">${escapeHtml(item.title)}</span>
                            <span class="badge bg-secondary text-uppercase">${escapeHtml(item.file_ext || "")}</span>
                            <i class="bi bi-download text-muted"></i>
                        </a>
                    `;
                })
                .join("");
        } catch (e) {
            downloadsContainer.innerHTML = `<div class="alert alert-danger mb-0">Unable to load documents now.</div>`;
        }
    }

    // Trigger once on initial page load.
    handleNavbarScroll();
    observeRevealElements();
    handleScrollSpy();
    loadNews();
    loadHomeSettings();
    loadAboutPosts();
    loadEventPosts();
    loadTestimonials();
    loadStaff();
    loadDepartments();
    loadCourses();
    loadGallery();
    loadFAQ();
    loadDownloads();

    document.addEventListener("click", (event) => {
        // Whole-card click navigates to the detail page; explicit "See More"
        // links inside the card handle their own navigation (native <a> behavior:
        // middle-click / ctrl-click / right-click "open in new tab" all work).
        const newsCard = event.target.closest(".news-card");
        if (newsCard) {
            if (event.target.closest("a")) return;
            const id = newsCard.getAttribute("data-news-id");
            const url = newsCard.getAttribute("data-news-url");
            if (id) {
                window.location.href = `news-details.php?id=${encodeURIComponent(id)}`;
            } else if (url) {
                window.open(url, "_blank", "noopener");
            }
            return;
        }

        const staffCard = event.target.closest(".staff-card");
        if (staffCard) {
            if (event.target.closest("a")) return;
            const id = staffCard.getAttribute("data-staff-id");
            if (id) window.location.href = `staff-details.php?id=${encodeURIComponent(id)}`;
            return;
        }

        const deptCard = event.target.closest(".dept-card");
        if (deptCard) {
            if (event.target.closest("a")) return;
            const deptId = deptCard.getAttribute("data-dept-id");
            const courseId = deptCard.getAttribute("data-course-id");
            if (deptId) window.location.href = `department-details.php?id=${encodeURIComponent(deptId)}`;
            else if (courseId) window.location.href = `course-details.php?id=${encodeURIComponent(courseId)}`;
            return;
        }

        const testimonialCard = event.target.closest(".testimonial-card");
        if (testimonialCard) {
            if (event.target.closest("a")) return;
            const id = testimonialCard.getAttribute("data-testimonial-id");
            if (id) window.location.href = `testimonial-details.php?id=${encodeURIComponent(id)}`;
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

        const galleryThumb = event.target.closest(".gallery-thumb");
        if (galleryThumb && galleryModal) {
            const image = galleryThumb.getAttribute("data-gallery-image") || "";
            const caption = galleryThumb.getAttribute("data-gallery-caption") || "Photo";
            galleryModalImage.src = image;
            galleryModalCaption.textContent = caption;
            galleryModal.show();
            return;
        }
    });
});
