    </main>

    <?php
    $footerAboutText = $siteSettings["footer_about_text"] ?? "A modern, trusted and professional university committed to academic excellence, based in Garowe, the capital of Puntland State, Somalia.";
    $footerCopyrightText = $siteSettings["footer_copyright_text"] ?? "© 2026 Admas University. All rights reserved.";
    $contactAddress = $contactAddress ?? ($siteSettings["contact_address"] ?? "Garowe, Puntland, Somalia");
    $contactEmail = $contactEmail ?? ($siteSettings["contact_email"] ?? "info@admasuniversity.edu.so");
    $contactPhone = $contactPhone ?? ($siteSettings["contact_phone"] ?? "+252 90 739 4611");
    $socialFacebook = $socialFacebook ?? ($siteSettings["social_facebook"] ?? "https://www.facebook.com/admaspuntland");
    $socialTwitter = $socialTwitter ?? ($siteSettings["social_twitter"] ?? "#");
    $socialInstagram = $socialInstagram ?? ($siteSettings["social_instagram"] ?? "#");
    ?>
    <footer class="footer-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h6>Admas University</h6>
                    <p class="text-white-50 small"><?php echo htmlspecialchars($footerAboutText); ?></p>
                </div>
                <div class="col-md-4">
                    <h6>Contact & Location</h6>
                    <div class="footer-contact-item"><i class="bi bi-geo-alt-fill"></i> <span><?php echo htmlspecialchars($contactAddress); ?></span></div>
                    <div class="footer-contact-item"><i class="bi bi-envelope-fill"></i> <a href="mailto:<?php echo htmlspecialchars($contactEmail); ?>"><?php echo htmlspecialchars($contactEmail); ?></a></div>
                    <div class="footer-contact-item"><i class="bi bi-telephone-fill"></i> <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^+\d]/', '', $contactPhone)); ?>"><?php echo htmlspecialchars($contactPhone); ?></a></div>
                </div>
                <div class="col-md-4">
                    <h6>Follow Us</h6>
                    <p class="text-white-50 small mb-2">Stay connected for the latest campus news and announcements.</p>
                    <div class="social-links">
                        <a href="<?php echo htmlspecialchars($socialFacebook); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="<?php echo htmlspecialchars($socialTwitter); ?>" target="_blank" rel="noopener" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="<?php echo htmlspecialchars($socialInstagram); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" />
            <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2">
                <small class="d-block text-white-50 text-center"><?php echo $footerCopyrightText; ?></small>
                <span class="text-white-50 d-none d-sm-inline">&middot;</span>
                <a href="admin.php" class="text-white-50 small">Staff Login</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
