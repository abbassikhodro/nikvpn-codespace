</main><!-- .fs-main -->

<!-- ============  FOOTER  ============ -->
<footer class="fs-footer">
    <!-- Footer wave divider -->
    <div class="fs-footer__wave">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,30 1440,60 L1440,120 L0,120 Z" fill="var(--c-bg-footer)"/>
        </svg>
    </div>

    <div class="fs-footer__body">
        <div class="container">
            <div class="fs-footer__grid">
                <!-- Brand column -->
                <div class="fs-footer__col fs-footer__brand">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fs-footer__logo">
                        <span class="fs-header__logo-icon"><i class="fas fa-gamepad"></i></span>
                        <span class="fs-header__logo-text">
                            <span class="text-gradient">Flavor</span> Store
                        </span>
                    </a>
                    <p class="fs-footer__desc">
                        Your trusted marketplace for premium gaming accounts.
                        Fast delivery, secure payments, and 24/7 support.
                    </p>
                    <div class="fs-footer__socials">
                        <a href="#" aria-label="Discord"><i class="fab fa-discord"></i></a>
                        <a href="#" aria-label="Telegram"><i class="fab fa-telegram"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick links -->
                <div class="fs-footer__col">
                    <h4 class="fs-footer__title">Quick Links</h4>
                    <ul class="fs-footer__links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">All Games</a></li>
                        <li><a href="#">Hot Deals</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Games -->
                <div class="fs-footer__col">
                    <h4 class="fs-footer__title">Games</h4>
                    <ul class="fs-footer__links">
                        <li><a href="#">Clash of Clans</a></li>
                        <li><a href="#">Clash Royale</a></li>
                        <li><a href="#">Call of Duty Mobile</a></li>
                        <li><a href="#">Brawl Stars</a></li>
                        <li><a href="#">Dota 2</a></li>
                        <li><a href="#">Fortnite</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="fs-footer__col">
                    <h4 class="fs-footer__title">Support</h4>
                    <ul class="fs-footer__links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Refund Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                    <div class="fs-footer__contact">
                        <p><i class="fas fa-envelope"></i> support@flavorstore.com</p>
                        <p><i class="fab fa-telegram"></i> @FlavorStoreSupport</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer bottom -->
    <div class="fs-footer__bottom">
        <div class="container">
            <div class="fs-footer__bottom-inner">
                <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Flavor Store. All rights reserved.</p>
                <div class="fs-footer__payments">
                    <span>We accept:</span>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-bitcoin"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to top -->
<button class="fs-back-to-top" id="fsBackToTop" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
