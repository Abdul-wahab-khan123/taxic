<?php include 'includes/header.php'; ?>

<!-- ==========================================================================
       CONTACT US MAIN SECTION (EXACT REFERENCE RECREATION)
       ========================================================================== -->
<main class="contact-hero-wrap">
    <div class="contact-hero-container">

        <!-- Left Column: Contact Information -->
        <div class="contact-info-col">
            <span class="contact-eyebrow">CONTACT <?php echo strtoupper($brandName); ?></span>
            <h1 class="contact-main-title">Have a question or<br>need to make a booking?</h1>
            <p class="contact-intro-text">We are here to help 24/7.</p>

            <div class="contact-details-list">

                <div class="contact-detail-row">
                    <span class="contact-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="#F7C719" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </span>
                    <span class="contact-detail-text"><?php echo $address; ?></span>
                </div>

                <div class="contact-detail-row">
                    <span class="contact-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="#F7C719" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                            <line x1="12" y1="18" x2="12.01" y2="18"></line>
                        </svg>
                    </span>
                    <a href="tel:<?php echo $number; ?>" class="contact-detail-link"><?php echo $number; ?></a>
                </div>

                <div class="contact-detail-row">
                    <span class="contact-detail-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="#F7C719" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                            </path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </span>
                    <a href="mailto:<?php echo $email; ?>" class="contact-detail-link"><?php echo $email; ?></a>
                </div>

            </div>
        </div>

        <!-- Right Column: Form -->
        <div class="contact-form-col">
            <div id="contact-status-notice"
                style="display: none; background: rgba(247, 199, 25, 0.12); border: 1px solid var(--vibe-yellow); border-radius: 6px; padding: 14px; margin-bottom: 16px; font-size: 0.95rem; color: #FFFFFF; line-height: 1.5;">
            </div>

            <form id="vibe-contact-form" class="metform-recreation">

                <!-- Row 1: First Name & Last Name -->
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">First Name <span class="req">*</span></label>
                        <input type="text" class="form-control" name="first_name" placeholder="e.g. John" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name <span class="req">*</span></label>
                        <input type="text" class="form-control" name="last_name" placeholder="e.g. Smith" required>
                    </div>
                </div>

                <!-- Row 2: Phone Number, Email, Enquiry Type -->
                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="req">*</span></label>
                        <input type="tel" class="form-control" name="phone" placeholder="e.g. <?php echo $number; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="e.g. name@example.com"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Enquiry Type <span class="req">*</span></label>
                        <select class="form-control" name="enquiry_type" required>
                            <option value="General Enquiry">General Enquiry</option>
                            <option value="Airport Transfer">Airport Transfer</option>
                            <option value="Taxi Booking">Taxi Booking</option>
                            <option value="Maxi Taxi">Maxi Taxi / Group Booking</option>
                            <option value="Car Hire / Hourly">Car Hire / Hourly</option>
                            <option value="Parcel Delivery">Parcel Delivery</option>
                        </select>
                    </div>
                </div>

                <!-- Row 3: Message / Trip Details -->
                <div class="form-row form-row-1">
                    <div class="form-group">
                        <label class="form-label">Message / Trip Details</label>
                        <textarea class="form-control form-textarea" name="message" rows="5"
                            placeholder="Enter as much as possible."></textarea>
                    </div>
                </div>

                <!-- Row 4: Verification Box -->
                <div class="form-row form-row-recaptcha">
                    <div class="recaptcha-box" id="recaptcha-box" onclick="this.classList.toggle('checked');">
                        <div class="recaptcha-left">
                            <div class="recaptcha-checkbox"></div>
                            <span class="recaptcha-label">Human Verification</span>
                        </div>
                        <div class="recaptcha-right">
                            <svg class="recaptcha-logo-img" viewBox="0 0 48 48">
                                <path fill="#4A90E2"
                                    d="M24 4C12.95 4 4 12.95 4 24s8.95 20 20 20 20-8.95 20-20S35.05 4 24 4zm0 6c7.73 0 14 6.27 14 14s-6.27 14-14 14S10 31.73 10 24 16.27 10 24 10z" />
                                <path fill="#555555" d="M22 14h4v12h-4z" />
                                <circle fill="#4A90E2" cx="24" cy="31" r="2" />
                            </svg>
                            <span class="recaptcha-text-sm">Protected</span>
                            <span class="recaptcha-links-sm">Privacy - Terms</span>
                        </div>
                    </div>
                </div>

                <!-- Row 5: Submit Button -->
                <div class="form-row form-row-submit">
                    <button type="submit" class="contact-submit-btn">
                        Send Message
                    </button>
                </div>

            </form>
        </div>

    </div>
</main>

<!-- ==========================================================================
       FULL-WIDTH EDGE-TO-EDGE GOOGLE MAP SECTION
       ========================================================================== -->
<section class="contact-map-edge" aria-label="Perth Location Map">
    <iframe src="https://maps.google.com/maps?t=m&output=embed&iwloc=near&z=16&q=<?php echo urlencode($address); ?>"
        width="100%" height="480" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade" title="<?php echo htmlspecialchars($address); ?> Location Map">
    </iframe>
</section>

<?php include 'includes/footer.php'; ?>
