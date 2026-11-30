<!-- ==========================================================================
       10. FOOTER
       ========================================================================== -->
<footer class="site-footer" id="contact">
    <div class="footer-container">
        <div class="footer-grid">
            <!-- Col 1: Brand & About -->
            <div class="footer-brand">
                <a href="./" class="footer-logo">
                    <img src="assets/images/Logo-gold.svg" alt="<?php echo $brandName; ?> Gold Logo" width="120" height="120" />
                </a>
                <p class="footer-brand-text">
                    Reliable, safe, and comfortable taxi services across Perth and
                    Western Australia. Professional drivers available.
                </p>
                <p class="footer-abn">ABN Number: <?php echo $abn; ?></p>
                <div class="footer-socials" role="list">
                    <a href="<?php echo $socialLinks['facebook']; ?>" target="_blank" rel="noopener noreferrer"
                        class="footer-social-link" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111" viewBox="0 0 24 24">
                            <path
                                d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.597 0 9 1.583 9 4.615V8z" />
                        </svg>
                    </a>
                    <a href="<?php echo $socialLinks['x']; ?>" target="_blank" rel="noopener noreferrer" class="footer-social-link"
                        aria-label="X Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="#111" viewBox="0 0 24 24">
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </a>
                    <a href="<?php echo $socialLinks['youtube']; ?>" target="_blank" rel="noopener noreferrer"
                        class="footer-social-link" aria-label="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#111" viewBox="0 0 24 24">
                            <path
                                d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Explore -->
            <div class="footer-nav-col">
                <h4 class="footer-heading">Explore</h4>
                <ul class="footer-links-list">
                    <li><a href="./">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Col 3: Contact Info -->
            <div class="footer-contact-col">
                <h4 class="footer-heading">Contact Info</h4>
                <ul class="footer-contact-list">
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#FFFFFF"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </span>
                        <a href="tel:<?php echo $number; ?>"><?php echo $number; ?></a>
                    </li>
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#FFFFFF"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </span>
                        <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                    </li>
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#FFFFFF"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </span>
                        <span><?php echo $address; ?></span>
                    </li>
                    <li class="footer-contact-item">
                        <span class="footer-contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#FFFFFF"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </span>
                        <span><?php echo $operatingHours; ?></span>
                    </li>
                </ul>

                <div class="footer-cta-wrapper">
                    <a href="https://wa.me/<?php echo $whatsapp; ?>" class="footer-btn footer-btn-wa" target="_blank"
                        rel="noopener noreferrer" aria-label="Chat with <?php echo $brandShort; ?> on WhatsApp">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="18" height="18"
                            aria-hidden="true">
                            <path
                                d="M16 2.5C8.55 2.5 2.5 8.55 2.5 16c0 2.38.63 4.62 1.82 6.61L2.5 29.5l7.07-1.85A13.43 13.43 0 0 0 16 29.5c7.45 0 13.5-6.05 13.5-13.5S23.45 2.5 16 2.5Zm0 24.55c-2.14 0-4.23-.58-6.04-1.69l-.43-.26-4.2 1.1 1.12-4.09-.28-.45A11.03 11.03 0 0 1 4.5 16C4.5 9.66 9.66 4.5 16 4.5S27.5 9.66 27.5 16 22.34 27.05 16 27.05Z" />
                            <path
                                d="M22.05 19.35c-.33-.16-1.95-.96-2.25-1.07-.3-.11-.52-.16-.74.16-.22.33-.85 1.07-1.04 1.29-.19.22-.38.25-.71.08-.33-.16-1.38-.51-2.63-1.62-.97-.87-1.63-1.94-1.82-2.27-.19-.33-.02-.51.14-.67.15-.15.33-.38.49-.57.16-.19.22-.33.33-.55.11-.22.05-.41-.03-.57-.08-.16-.74-1.78-1.01-2.44-.26-.64-.53-.55-.74-.56h-.63c-.22 0-.57.08-.87.41-.3.33-1.14 1.11-1.14 2.71s1.17 3.14 1.33 3.36c.16.22 2.3 3.51 5.57 4.92.78.34 1.39.54 1.87.69.79.25 1.5.21 2.06.13.63-.09 1.95-.8 2.22-1.57.27-.77.27-1.43.19-1.57-.08-.14-.3-.22-.63-.38Z" />
                        </svg>
                        <span>WHATSAPP</span>
                    </a>
                    <a href="tel:<?php echo $number; ?>" class="footer-btn footer-btn-call" aria-label="Call <?php echo $brandShort; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>CALL NOW</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom-divider"></div>

        <div class="footer-bottom-bar">
            <p>
                © <?php echo $copyrightYear; ?> <?php echo $brandName; ?>. All Rights Reserved. Developed by
                <strong><a title="<?php echo $developerTitle; ?>" href="<?php echo $developerUrl; ?>" target="_blank" rel="noopener"
                        style="color: #ffffff; font-weight: 700"><?php echo $developerName; ?></a></strong>.
            </p>
        </div>
    </div>
</footer>

<!-- ==========================================================================
       11. FLOATING WHATSAPP BUTTON (joinchat)
       ========================================================================== -->
<!-- Floating WhatsApp Button with Joinchat Modal -->
<div class="joinchat-widget" id="joinchat-widget">
    <div class="joinchat__box" id="joinchat-box">
        <div class="joinchat__header">
            <div class="joinchat__title">
                <svg class="joinchat__wa-logo" width="110" height="26" viewBox="0 0 120 28" fill="#FFFFFF">
                    <path
                        d="M117.2 17c0 .4-.2.7-.4 1-.1.3-.4.5-.7.7l-1 .2c-.5 0-.9 0-1.2-.2l-.7-.7a3 3 0 0 1-.4-1 5.4 5.4 0 0 1 0-2.3c0-.4.2-.7.4-1l.7-.7a2 2 0 0 1 1.1-.3 2 2 0 0 1 1.8 1l.4 1a5.3 5.3 0 0 1 0 2.3m2.5-3c-.1-.7-.4-1.3-.8-1.7a4 4 0 0 0-1.3-1.2c-.6-.3-1.3-.4-2-.4-.6 0-1.2.1-1.7.4a3 3 0 0 0-1.2 1.1V11H110v13h2.7v-4.5c.4.4.8.8 1.3 1 .5.3 1 .4 1.6.4a4 4 0 0 0 3.2-1.5c.4-.5.7-1 .8-1.6.2-.6.3-1.2.3-1.9s0-1.3-.3-2zm-13.1 3c0 .4-.2.7-.4 1l-.7.7-1.1.2c-.4 0-.8 0-1-.2-.4-.2-.6-.4-.8-.7a3 3 0 0 1-.4-1 5.4 5.4 0 0 1 0-2.3c0-.4.2-.7.4-1 .1-.3.4-.5.7-.7a2 2 0 0 1 1-.3 2 2 0 0 1 1.9 1l.4 1a5.4 5.4 0 0 1 0 2.3m1.7-4.7a4 4 0 0 0-3.3-1.6c-.6 0-1.2.1-1.7.4a3 3 0 0 0-1.2 1.1V11h-2.6v13h2.7v-4.5c.3.4.7.8 1.2 1 .6.3 1.1.4 1.7.4a4 4 0 0 0 3.2-1.5c.4-.5.6-1 .8-1.6s.3-1.2.3-1.9-.1-1.3-.3-2c-.2-.6-.4-1.2-.8-1.6m-17.5 3.2 1.7-5 1.7 5zm.2-8.2-5 13.4h3l1-3h5l1 3h3L94 7.3zm-5.3 9.1-.6-.8-1-.5a11.6 11.6 0 0 0-2.3-.5l-1-.3a2 2 0 0 1-.6-.3.7.7 0 0 1-.3-.6c0-.2 0-.4.2-.5l.3-.3h.5l.5-.1c.5 0 .9 0 1.2.3.4.1.6.5.6 1h2.5c0-.6-.2-1.1-.4-1.5a3 3 0 0 0-1-1 4 4 0 0 0-1.3-.5 7.7 7.7 0 0 0-3 0c-.6.1-1 .3-1.4.5l-1 1a3 3 0 0 0-.4 1.5 2 2 0 0 0 1 1.8l1 .5 1.1.3 2.2.6c.6.2.8.5.8 1l-.1.5-.4.4a2 2 0 0 1-.6.2 2.8 2.8 0 0 1-1.4 0 2 2 0 0 1-.6-.3l-.5-.5-.2-.8H77c0 .7.2 1.2.5 1.6.2.5.6.8 1 1 .4.3.9.5 1.4.6a8 8 0 0 0 3.3 0c.5 0 1-.2 1.4-.5a3 3 0 0 0 1-1c.3-.5.4-1 .4-1.6 0-.5 0-.9-.3-1.2M74.7 8h-2.6v3h-1.7v1.7h1.7v5.8c0 .5 0 .9.2 1.2l.7.7 1 .3a7.8 7.8 0 0 0 2 0h.7v-2.1a3.4 3.4 0 0 1-.8 0l-1-.1-.2-1v-4.8h2V11h-2zm-7.6 9v.5l-.3.8-.7.6c-.2.2-.7.2-1.2.2h-.6l-.5-.2a1 1 0 0 1-.4-.4l-.1-.6.1-.6.4-.4.5-.3a4.8 4.8 0 0 1 1.2-.2 8 8 0 0 0 1.2-.2l.4-.3v1zm2.6 1.5v-5c0-.6 0-1.1-.3-1.5l-1-.8-1.4-.4a10.9 10.9 0 0 0-3.1 0l-1.5.6c-.4.2-.7.6-1 1a3 3 0 0 0-.5 1.5h2.7c0-.5.2-.9.5-1a2 2 0 0 1 1.3-.4h.6l.6.2.3.4.2.7c0 .3 0 .5-.3.6-.1.2-.4.3-.7.4l-1 .1a22 22 0 0 0-2.4.4l-1 .5c-.3.2-.6.5-.8.9-.2.3-.3.8-.3 1.3s.1 1 .3 1.3c.1.4.4.7.7 1l1 .4c.4.2.9.2 1.3.2a6 6 0 0 0 1.8-.2c.6-.2 1-.5 1.5-1a4 4 0 0 0 .2 1H70l-.3-1zm-11-6.7c-.2-.4-.6-.6-1-.8-.5-.2-1-.3-1.8-.3-.5 0-1 .1-1.5.4a3 3 0 0 0-1.3 1.2v-5h-2.7v13.4H53v-5.1c0-1 .2-1.7.5-2.2.3-.4.9-.6 1.6-.6.6 0 1 .2 1.3.6s.4 1 .4 1.8v5.5h2.7v-6c0-.6 0-1.2-.2-1.6 0-.5-.3-1-.5-1.3zm-14 4.7-2.3-9.2h-2.8l-2.3 9-2.2-9h-3l3.6 13.4h3l2.2-9.2 2.3 9.2h3l3.6-13.4h-3zm-24.5.2L18 15.6c-.3-.1-.6-.2-.8.2A20 20 0 0 1 16 17c-.2.2-.4.3-.7.1-.4-.2-1.5-.5-2.8-1.7-1-1-1.7-2-2-2.4-.1-.4 0-.5.2-.7l.5-.6.4-.6v-.6L10.4 8c-.3-.6-.6-.5-.8-.6H9c-.2 0-.6.1-.9.5C7.8 8.2 7 9 7 10.7s1.3 3.4 1.4 3.6c.2.3 2.5 3.7 6 5.2l1.9.8c.8.2 1.6.2 2.2.1s2-.8 2.3-1.6c.3-.9.3-1.5.2-1.7l-.7-.4zM14 25.3c-2 0-4-.5-5.8-1.6l-.4-.2-4.4 1.1 1.2-4.2-.3-.5A11.5 11.5 0 0 1 22.1 5.7 11.5 11.5 0 0 1 14 25.3M14 0A13.8 13.8 0 0 0 2 20.7L0 28l7.3-2A13.8 13.8 0 1 0 14 0" />
                </svg>
            </div>
            <button type="button" class="joinchat__close-btn" id="joinchat-close" aria-label="Close Chat">
                ✕
            </button>
        </div>
        <div class="joinchat__body">
            <div class="joinchat__bubble">
                Hello 👋, welcome to <strong><?php echo $brandName; ?></strong>
            </div>
            <div class="joinchat__bubble">Can we help you?</div>
            <a href="https://wa.me/<?php echo $whatsapp; ?>?text=Hi%20*<?php echo urlencode($brandName); ?>*!%20I%20need%20more%20info%20about%20<?php echo urlencode($brandName); ?>"
                target="_blank" rel="noopener noreferrer" class="joinchat__open-btn">
                <span>Open Chat</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
            </a>
        </div>
    </div>

    <button type="button" class="floating-wa-btn" id="joinchat-btn" aria-label="Chat with <?php echo $brandShort; ?> on WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
            <path
                d="M16 2.5C8.55 2.5 2.5 8.55 2.5 16c0 2.38.63 4.62 1.82 6.61L2.5 29.5l7.07-1.85A13.43 13.43 0 0 0 16 29.5c7.45 0 13.5-6.05 13.5-13.5S23.45 2.5 16 2.5Zm0 24.55c-2.14 0-4.23-.58-6.04-1.69l-.43-.26-4.2 1.1 1.12-4.09-.28-.45A11.03 11.03 0 0 1 4.5 16C4.5 9.66 9.66 4.5 16 4.5S27.5 9.66 27.5 16 22.34 27.05 16 27.05Z" />
            <path
                d="M22.05 19.35c-.33-.16-1.95-.96-2.25-1.07-.3-.11-.52-.16-.74.16-.22.33-.85 1.07-1.04 1.29-.19.22-.38.25-.71.08-.33-.16-1.38-.51-2.63-1.62-.97-.87-1.63-1.94-1.82-2.27-.19-.33-.02-.51.14-.67.15-.15.33-.38.49-.57.16-.19.22-.33.33-.55.11-.22.05-.41-.03-.57-.08-.16-.74-1.78-1.01-2.44-.26-.64-.53-.55-.74-.56h-.63c-.22 0-.57.08-.87.41-.3.33-1.14 1.11-1.14 2.71s1.17 3.14 1.33 3.36c.16.22 2.3 3.51 5.57 4.92.78.34 1.39.54 1.87.69.79.25 1.5.21 2.06.13.63-.09 1.95-.8 2.22-1.57.27-.77.27-1.43.19-1.57-.08-.14-.3-.22-.63-.38Z" />
        </svg>
    </button>
</div>

<!-- ==========================================================================
       BOOKING POPUP MODAL ("Book a Taxi in Seconds")
       ========================================================================== -->
<div class="booking-modal-backdrop" id="booking-modal">
    <div class="booking-modal-content">
        <button type="button" class="booking-modal-close" id="booking-close" aria-label="Close Booking Modal">
            ✕
        </button>
        <div class="booking-modal-header">
            <h2 class="booking-modal-title">Book a Taxi in Seconds</h2>
            <p class="booking-modal-subtitle">Reliable pickups across Perth.</p>
        </div>

        <div id="booking-status-notice" style="
            display: none;
            background: rgba(247, 199, 25, 0.12);
            border: 1px solid var(--vibe-yellow);
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 16px;
            font-size: 0.9rem;
            color: #ffffff;
            text-align: center;
            line-height: 1.5;
          "></div>
        <form id="booking-form" onsubmit="handleBookingSubmit(event)">
            <div class="booking-form-grid">
                <div class="booking-field-group booking-form-full">
                    <label class="booking-field-label">Pickup Location *</label>
                    <input type="text" class="booking-field-input" placeholder="Enter your Pickup location" required />
                </div>

                <div class="booking-field-group booking-form-full">
                    <label class="booking-field-label">Dropoff Location *</label>
                    <input type="text" class="booking-field-input" placeholder="Enter your Dropoff location" required />
                </div>

                <div class="booking-field-group booking-form-full">
                    <label class="booking-field-label">Select Vehicle Type *</label>
                    <select class="booking-field-select" required>
                        <option value="">Select vehicle...</option>
                        <option value="sedan">Sedan Taxis 4 Pax</option>
                        <option value="suv">SUV Taxis</option>
                        <option value="wagon">Wagon 4 Pax + Luggage</option>
                        <option value="maxi">Maxi Taxi 7 Pax</option>
                        <option value="babysedan">Baby Seat Sedan</option>
                        <option value="babymaxi">Baby Seat Maxi Taxi 7 Pax</option>
                        <option value="parcel">Parcel Delivery</option>
                        <option value="maxiwheelchair">
                            Maxi Taxi 10 Pax + Wheelchair
                        </option>
                    </select>
                </div>

                <div class="booking-field-group">
                    <label class="booking-field-label">Phone Number *</label>
                    <input type="tel" class="booking-field-input" placeholder="e.g. <?php echo $number; ?>" required />
                </div>

                <div class="booking-field-group">
                    <label class="booking-field-label">Email Address *</label>
                    <input type="email" class="booking-field-input" placeholder="e.g. name@example.com" required />
                </div>

                <div class="booking-field-group">
                    <label class="booking-field-label">First Name *</label>
                    <input type="text" class="booking-field-input" placeholder="e.g. John" required />
                </div>

                <div class="booking-field-group">
                    <label class="booking-field-label">Last Name *</label>
                    <input type="text" class="booking-field-input" placeholder="e.g. Smith" required />
                </div>

                <div class="booking-field-group booking-form-full">
                    <label class="booking-field-label">Special Instructions / Notes</label>
                    <textarea class="booking-field-input" rows="3"
                        placeholder="Flight number, terminal, baby seat requirement, or luggage notes (Optional)"></textarea>
                </div>

                <div class="booking-form-full">
                    <button type="submit" class="booking-submit-btn">
                        CONFIRM &amp; BOOK TAXI
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Interactive JavaScript -->
<script src="assets/js/script.js"></script>
</body>

</html>
