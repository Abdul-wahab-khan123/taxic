
<?php include 'includes/header.php'; ?>

<main id="main-content">

    <section class="vibe-hero" role="banner" aria-labelledby="hero-heading">
        <div class="vibe-hero__slideshow" aria-hidden="true">
            <div class="vibe-hero__slide active" style="background-image: url(&quot;assets/images/hero-slide-1.webp&quot;)">
            </div>
            <div class="vibe-hero__slide" style="background-image: url(&quot;assets/images/hero-slide-2.webp&quot;)"></div>
            <div class="vibe-hero__slide" style="background-image: url(&quot;assets/images/hero-slide-3.webp&quot;)"></div>
            <div class="vibe-hero__slide" style="background-image: url(&quot;assets/images/hero-slide-4.webp&quot;)"></div>
        </div>
        <div class="vibe-hero__overlay" aria-hidden="true"></div>
        <div class="vibe-hero__orb vibe-hero__orb--1" aria-hidden="true"></div>
        <div class="vibe-hero__orb vibe-hero__orb--2" aria-hidden="true"></div>
        <div class="vibe-hero__orb vibe-hero__orb--3" aria-hidden="true"></div>
        <div class="vibe-hero__grid-pattern" aria-hidden="true"></div>
        <div class="vibe-hero__content">
            <div class="vibe-hero__badge" role="status">
                <span class="vibe-hero__badge-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="currentColor" aria-hidden="true">
                        <path
                            d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" />
                    </svg>
                </span>
                <span class="vibe-hero__badge-text">Perth's #1 Rated Taxi Service</span>
            </div>
            <h1 id="hero-heading" class="vibe-hero__headline">
                <span class="vibe-hero__headline-line">Reliable Taxi Services</span>
                <span class="vibe-hero__headline-line">
                    in <span class="vibe-hero__headline-highlight">Perth</span> &
                    Airport Transfers
                </span>
            </h1>
            <p class="vibe-hero__tagline">
                Your Ride, Your Way — Anytime, Anywhere
            </p>
            <p class="vibe-hero__subheadline">
                <span class="vibe-hero__subheadline-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </span>
                Professional drivers • Timely pickups • Comfortable rides across WA
            </p>
            <div class="vibe-hero-cta">
                <a href="#book" class="vibe-cta-btn vibe-cta-book" aria-label="Book a taxi ride now">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path
                            d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.5 2.8C1.4 11.3 1 12.1 1 13v3c0 .6.4 1 1 1h2" />
                        <circle cx="7" cy="17" r="2" />
                        <circle cx="17" cy="17" r="2" />
                    </svg>
                    <span>BOOK A RIDE NOW</span>
                </a>
                <a href="contact.php" class="vibe-cta-btn vibe-cta-quote" aria-label="Get a fare quote"><svg
                        xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                    <span>GET A QUOTE</span>
                </a>
                <a href="<?php echo $whatsappUrl; ?>" class="vibe-cta-btn vibe-cta-whatsapp" target="_blank"
                    rel="noopener noreferrer" aria-label="Chat with <?php echo $brandShort; ?> on WhatsApp"><svg
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="25" height="25"
                        fill="currentColor" aria-hidden="true">
                        <!-- WhatsApp outer logo -->
                        <path
                            d="M16 2.5C8.55 2.5 2.5 8.55 2.5 16c0 2.38.63 4.62 1.82 6.61L2.5 29.5l7.07-1.85A13.43 13.43 0 0 0 16 29.5c7.45 0 13.5-6.05 13.5-13.5S23.45 2.5 16 2.5Zm0 24.55c-2.14 0-4.23-.58-6.04-1.69l-.43-.26-4.2 1.1 1.12-4.09-.28-.45A11.03 11.03 0 0 1 4.5 16C4.5 9.66 9.66 4.5 16 4.5S27.5 9.66 27.5 16 22.34 27.05 16 27.05Z" />

                        <!-- WhatsApp handset -->
                        <path
                            d="M22.05 19.35c-.33-.16-1.95-.96-2.25-1.07-.3-.11-.52-.16-.74.16-.22.33-.85 1.07-1.04 1.29-.19.22-.38.25-.71.08-.33-.16-1.38-.51-2.63-1.62-.97-.87-1.63-1.94-1.82-2.27-.19-.33-.02-.51.14-.67.15-.15.33-.38.49-.57.16-.19.22-.33.33-.55.11-.22.05-.41-.03-.57-.08-.16-.74-1.78-1.01-2.44-.26-.64-.53-.55-.74-.56h-.63c-.22 0-.57.08-.87.41-.3.33-1.14 1.11-1.14 2.71s1.17 3.14 1.33 3.36c.16.22 2.3 3.51 5.57 4.92.78.34 1.39.54 1.87.69.79.25 1.5.21 2.06.13.63-.09 1.95-.8 2.22-1.57.27-.77.27-1.43.19-1.57-.08-.14-.3-.22-.63-.38Z" />
                    </svg><span>WHATSAPP</span>
                </a>
                <a href="tel:<?php echo $number; ?>" class="vibe-cta-btn vibe-cta-call" aria-label="Call <?php echo $brandShort; ?>"><svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg><span>CALL NOW</span>
                </a>
            </div>
        </div>
        <div class="vibe-hero__floating-card vibe-hero__floating-card--1" aria-hidden="true">
            <div class="vibe-hero__floating-card-icon">✓</div>
            <div class="vibe-hero__floating-card-text">
                <strong>Airport pickup</strong>
                <span>Just booked</span>
            </div>
        </div>
        <div class="vibe-hero__floating-card vibe-hero__floating-card--2" aria-hidden="true">
            <div class="vibe-hero__floating-card-icon">★</div>
            <div class="vibe-hero__floating-card-text">
                <strong>5-star review</strong>
                <span>"Best taxi service!"</span>
            </div>
        </div>
    </section>

    <div id="about">
        <section class="vibe-intro" aria-labelledby="intro-heading">
            <div class="vibe-intro__container">
                <header class="vibe-intro__header">
                    <div class="vibe-intro__label">
                        <span class="vibe-intro__label-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                        </span>
                        About Us
                    </div>
                    <h2 id="intro-heading" class="vibe-intro__heading">
                        Welcome to
                        <span class="vibe-intro__heading-highlight"><?php echo $brandShort; ?></span>
                        Perth
                    </h2>
                    <p class="vibe-intro__tagline"><?php echo $tagline; ?></p>
                </header>
                <div class="vibe-intro__content">
                    <div class="vibe-intro__card">
                        <div class="vibe-intro__card-glow" aria-hidden="true"></div>
                        <div class="vibe-intro__text">
                            <p>
                                <strong><?php echo $brandName; ?></strong> is a premier taxi service
                                offering reliable and comfortable rides across the city and
                                to key destinations such as Perth Airport. We are known for
                                our professional drivers and easy booking process, making
                                getting around Perth convenient for everyone.
                            </p>
                            <p>
                                Whether you need a quick sedan for a business meeting, a
                                spacious maxi taxi for a night out, or a timely airport
                                transfer, <?php echo $brandShort; ?> guarantees a
                                <em>safe and hassle-free journey</em>.
                            </p>
                        </div>
                    </div>
                    <div class="vibe-intro__features" role="list" aria-label="Key features">
                        <a href="#cta" class="vibe-intro__feature" role="listitem">
                            <div class="vibe-intro__feature-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <div class="vibe-intro__feature-content">
                                <span class="vibe-intro__feature-title">24/7 Availability</span>
                                <span class="vibe-intro__feature-desc">Book anytime, day or night. We're always
                                    ready.</span>
                            </div>
                            <div class="vibe-intro__feature-arrow" aria-hidden="true">
                                →
                            </div>
                        </a><a href="#cta" class="vibe-intro__feature" role="listitem">
                            <div class="vibe-intro__feature-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                            <div class="vibe-intro__feature-content">
                                <span class="vibe-intro__feature-title">Professional Chauffeurs</span>
                                <span class="vibe-intro__feature-desc">Vetted, licensed, and customer-focused
                                    drivers.</span>
                            </div>
                            <div class="vibe-intro__feature-arrow" aria-hidden="true">
                                →
                            </div>
                        </a><a href="#cta" class="vibe-intro__feature" role="listitem">
                            <div class="vibe-intro__feature-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <line x1="12" y1="1" x2="12" y2="23" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                            <div class="vibe-intro__feature-content">
                                <span class="vibe-intro__feature-title">Transparent Pricing</span>
                                <span class="vibe-intro__feature-desc">Fixed quotes and regulated meter fares. No
                                    surprises.</span>
                            </div>
                            <div class="vibe-intro__feature-arrow" aria-hidden="true">
                                →
                            </div>
                        </a><a href="#cta" class="vibe-intro__feature vibe-intro__feature--highlight" role="listitem">
                            <div class="vibe-intro__feature-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" />
                                </svg>
                            </div>
                            <div class="vibe-intro__feature-content">
                                <span class="vibe-intro__feature-title">Airport Specialists</span>
                                <span class="vibe-intro__feature-desc">Perth Airport transfers T1-T4. Never miss a
                                    flight.</span>
                            </div>
                            <div class="vibe-intro__feature-arrow" aria-hidden="true">
                                →
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="services">
        <section class="vibe-services" aria-labelledby="services-heading">
            <div class="vibe-services__container">
                <header class="vibe-services__header">
                    <div class="vibe-services__label">
                        <span class="vibe-services__label-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" />
                                <rect x="14" y="3" width="7" height="7" />
                                <rect x="14" y="14" width="7" height="7" />
                                <rect x="3" y="14" width="7" height="7" />
                            </svg>
                        </span>
                        Our Services
                    </div>
                    <h2 id="services-heading" class="vibe-services__heading">
                        Our Taxi
                        <span class="vibe-services__heading-highlight">Fleet</span> &
                        Services
                    </h2>
                    <p class="vibe-services__intro">
                        From solo trips to group travel, we have the perfect vehicle for
                        every journey.
                    </p>
                </header>
                <div class="vibe-services__grid" role="list" aria-label="Available taxi services in Perth">
                    <article class="vibe-service-card" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg fill="currentColor" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 98.967 98.967"
                                xml:space="preserve">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <g>
                                        <g>
                                            <path
                                                d="M17.275,52.156c-4.124,0-7.468,3.343-7.468,7.468c0,0.318,0.026,0.631,0.066,0.938c0.463,3.681,3.596,6.528,7.401,6.528 c3.908,0,7.112-3.004,7.437-6.83c0.017-0.209,0.031-0.422,0.031-0.637C24.743,55.499,21.4,52.156,17.275,52.156z M13.537,56.81 l1.522,1.523c-0.118,0.203-0.211,0.422-0.271,0.656h-2.146C12.752,58.177,13.063,57.435,13.537,56.81z M12.632,60.282h2.163 c0.061,0.23,0.151,0.448,0.271,0.648l-1.526,1.525C13.067,61.835,12.749,61.093,12.632,60.282z M16.629,64.263 c-0.809-0.113-1.544-0.43-2.166-0.899l1.518-1.519c0.2,0.117,0.419,0.203,0.648,0.263V64.263z M16.629,57.14 c-0.235,0.062-0.455,0.154-0.66,0.275l-1.521-1.521c0.625-0.475,1.367-0.789,2.181-0.902V57.14z M17.922,54.99 c0.814,0.113,1.557,0.429,2.181,0.903l-1.52,1.521c-0.204-0.121-0.426-0.213-0.66-0.275L17.922,54.99L17.922,54.99z M17.922,64.261v-2.152c0.23-0.061,0.447-0.146,0.647-0.264l1.519,1.519C19.466,63.833,18.73,64.148,17.922,64.261z M21.014,62.462l-1.531-1.533c0.12-0.201,0.217-0.416,0.278-0.646h2.146C21.793,61.091,21.488,61.839,21.014,62.462z M19.764,58.989c-0.061-0.234-0.153-0.453-0.271-0.656l1.524-1.523c0.471,0.625,0.782,1.367,0.894,2.18H19.764z">
                                            </path>
                                            <path
                                                d="M79.284,52.156c-4.124,0-7.468,3.343-7.468,7.468c0,0.318,0.026,0.631,0.066,0.938c0.463,3.681,3.596,6.528,7.4,6.528 c3.908,0,7.112-3.004,7.438-6.83c0.017-0.209,0.031-0.422,0.031-0.637C86.753,55.499,83.409,52.156,79.284,52.156z M75.546,56.81 l1.521,1.523c-0.118,0.203-0.211,0.422-0.271,0.656H74.65C74.761,58.177,75.072,57.435,75.546,56.81z M74.642,60.282h2.163 c0.061,0.23,0.151,0.448,0.271,0.648l-1.525,1.525C75.076,61.835,74.757,61.093,74.642,60.282z M78.638,64.263 c-0.809-0.113-1.544-0.43-2.166-0.899l1.518-1.519c0.2,0.117,0.419,0.203,0.648,0.263V64.263z M78.638,57.14 c-0.235,0.062-0.455,0.154-0.66,0.275l-1.521-1.521c0.625-0.475,1.366-0.789,2.181-0.902V57.14z M79.932,54.99 c0.814,0.113,1.557,0.429,2.181,0.903l-1.521,1.521c-0.204-0.121-0.426-0.215-0.66-0.275V54.99z M79.932,64.261v-2.152 c0.23-0.061,0.447-0.146,0.647-0.264l1.519,1.519C81.476,63.833,80.739,64.148,79.932,64.261z M83.023,62.462l-1.531-1.531 c0.12-0.202,0.218-0.416,0.278-0.647h2.146C83.802,61.091,83.498,61.839,83.023,62.462z M81.773,58.989 c-0.061-0.234-0.152-0.453-0.271-0.656l1.523-1.523c0.472,0.625,0.782,1.367,0.895,2.18H81.773z">
                                            </path>
                                            <path
                                                d="M97.216,48.29v-5.526c0-0.889-0.646-1.642-1.524-1.779c-2.107-0.33-5.842-0.953-7.52-1.47 c-2.406-0.742-11.702-4.678-14.921-5.417c-3.22-0.739-17.738-4.685-31.643,0.135c-2.353,0.815-12.938,5.875-19.162,8.506 c-1.833,0.04-19.976,3.822-20.942,6.414c-0.966,2.593-1.269,3.851-1.447,4.509c-0.178,0.658,0,3.807,1.348,6 c1.374,0.777,4.019,1.299,7.077,1.649c-0.035-0.187-0.073-0.371-0.097-0.56c-0.053-0.404-0.078-0.773-0.078-1.125 c0-4.945,4.022-8.969,8.968-8.969s8.968,4.023,8.968,8.969c0,0.254-0.017,0.506-0.036,0.754c-0.047,0.555-0.147,1.094-0.292,1.613 c0.007,0,0.024,0,0.024,0l44.516-0.896c-0.02-0.115-0.046-0.229-0.061-0.346c-0.053-0.402-0.078-0.772-0.078-1.125 c0-4.945,4.022-8.968,8.968-8.968c4.946,0,8.969,4.022,8.969,8.968c0,0.019-0.002,0.035-0.003,0.053l0.19-0.016l7.611-1.433 c0,0,2.915-1.552,2.915-5.822C98.967,49.56,97.216,48.29,97.216,48.29z M53.057,43.051L36.432,43.56 c0.306-2.491-1.169-3.05-1.169-3.05c6.609-5.999,19.929-6.202,19.929-6.202L53.057,43.051z M71.715,42.29l-15.15,0.509l1.373-8.49 c7.83-0.102,12.303,1.626,12.303,1.626l2.237,3.61L71.715,42.29z M80.256,42.238h-4.221l-4.22-5.795 c3.166,1.26,5.7,2.502,7.209,3.287C79.94,40.206,80.44,41.223,80.256,42.238z">
                                            </path>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Sedan Taxis</h3>
                        <p class="vibe-service-card__text">
                            Comfortable and economical for everyday travel and solo
                            commuters.
                        </p>
                        <span class="vibe-service-card__tag">Popular</span>
                        <a href="#book" class="vibe-service-card__cta book">Book a Sedan →</a>
                    </article>
                    <article class="vibe-service-card" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg fill="currentColor" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 260 140"
                                enable-background="new 0 0 260 140" xml:space="preserve">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <path
                                        d="M246,90.011V59.995c0-5.523-4.48-9.995-10-9.995h-50L156.97,6.416C155.11,3.634,152.34,2,149,2H28 c-5.52,0-10,4.446-10,9.969V30h-8c-4.42,0-8,3.56-8,7.983v40.022C2,82.427,5.58,86,10,86h8v20h16.458 c2.8-15.959,16.702-28.066,33.462-28.066c16.75,0,30.708,12.107,33.518,28.066h72.958c2.8-15.959,16.764-28.066,33.524-28.066 c16.75,0,30.624,12.107,33.434,28.066H250c4.42,0,8-3.563,8-7.985v-8.004H246z M86,50H30V13.97h56V50z M98,50V13.97h48L170,50H98z M68,138c-14.336,0-26.083-11.706-26.083-26.051s11.664-26.014,26-26.014s26,11.669,26,26.014S82.336,138,68,138z M67.917,99.943 c-6.617,0-12,5.386-12,12.006c0,6.621,5.383,12.006,12,12.006s12-5.386,12-12.006C79.917,105.329,74.534,99.943,67.917,99.943z M208,138c-14.337,0-26.083-11.706-26.083-26.051s11.663-26.014,26-26.014s26,11.669,26,26.014S222.337,138,208,138z M207.917,99.943c-6.617,0-12,5.386-12,12.006c0,6.621,5.383,12.006,12,12.006s12-5.386,12-12.006 C219.917,105.329,214.534,99.943,207.917,99.943z">
                                    </path>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">SUV Taxis</h3>
                        <p class="vibe-service-card__text">
                            Extra space and legroom for families or small groups traveling
                            together.
                        </p>
                        <a href="#book" class="vibe-service-card__cta book">Book an SUV →</a>
                    </article>
                    <article class="vibe-service-card" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve"
                                fill="currentColor">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <g>
                                        <path fill="currentColor"
                                            d="M113.5,297.328c-31.344,0-56.75,25.406-56.75,56.75s25.406,56.75,56.75,56.75s56.75-25.406,56.75-56.75 S144.844,297.328,113.5,297.328z M113.5,377.328c-12.828,0-23.234-10.406-23.234-23.25s10.406-23.25,23.234-23.25 c12.844,0,23.25,10.406,23.25,23.25S126.344,377.328,113.5,377.328z">
                                        </path>
                                        <path fill="currentColor"
                                            d="M393.969,297.328c-31.344,0-56.75,25.406-56.75,56.75s25.406,56.75,56.75,56.75s56.75-25.406,56.75-56.75 S425.313,297.328,393.969,297.328z M393.969,377.328c-12.844,0-23.234-10.406-23.234-23.25s10.391-23.25,23.234-23.25 s23.25,10.406,23.25,23.25S406.813,377.328,393.969,377.328z">
                                        </path>
                                        <path fill="currentColor"
                                            d="M493.547,249.469l-56.281-25.594c-4.406-2-8.281-4.984-11.344-8.719l-74.734-102.453 c-5.969-7.313-14.922-11.531-24.359-11.531H53.656c-14.203,0-26.641,9.5-30.375,23.188L1.109,216.766 C0.375,219.469,0,222.25,0,225.063v109.891c0,17.375,14.094,31.469,31.469,31.469h15.359c-0.734-4.016-1.172-8.125-1.172-12.344 c0-37.406,30.438-67.859,67.844-67.859c37.422,0,67.859,30.453,67.859,67.859c0,4.219-0.438,8.328-1.172,12.344h147.109 c-0.734-4.016-1.172-8.125-1.172-12.344c0-37.406,30.438-67.859,67.844-67.859c37.422,0,67.859,30.453,67.859,67.859 c0,4.219-0.438,8.328-1.172,12.344h19.875c17.375,0,31.469-14.094,31.469-31.469v-56.828 C512,265.781,504.781,254.578,493.547,249.469z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Wagon Taxis</h3>
                        <p class="vibe-service-card__text">
                            Ideal for extra luggage or longer trips across Western
                            Australia.
                        </p>
                        <a href="#book" class="vibe-service-card__cta book">Book a Wagon →</a>
                    </article>
                    <article class="vibe-service-card" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg version="1.1" id="Capa_2" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 39.318 39.318"
                                xml:space="preserve" fill="currentColor">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <g>
                                        <path style="fill: currentColor"
                                            d="M0.103,21.546h39.215v3.353h-2.805c0-1.826-1.483-3.31-3.312-3.31c-1.829,0-3.31,1.48-3.31,3.31 H9.615c0-1.826-1.481-3.31-3.312-3.31c-1.824,0-3.31,1.48-3.31,3.31h-2.85C0.144,24.898-0.15,23.125,0.103,21.546z M39.318,16.807 v4.114H2.727v-0.92H1.2v0.92H0.24c0.185-0.658,0.493-1.229,1.009-1.541C3.087,18.276,5.9,17.806,5.9,17.806s2.304-2.969,4.58-4.84 h-0.471c-0.409,0-0.744-0.335-0.744-0.748s0.335-0.747,0.744-0.747h3.374h0.193c3.2,0,22.091,0,23.533,0 C38.583,11.472,39.318,16.807,39.318,16.807z M16.925,12.966c0,0-1.941,0-3.348,0h-0.515c-1.379,0-4.275,3.677-4.275,3.677h8.139 L16.925,12.966L16.925,12.966z M24.972,12.966h-6.394v3.677h6.394C24.972,16.643,24.972,12.966,24.972,12.966z M32.006,12.922 h-6.245v3.681h6.245V12.922z M37.478,16.643l-0.828-3.677h-3.861v3.677H37.478z M9.171,24.898c0,1.631-1.316,2.948-2.945,2.948 s-2.948-1.319-2.948-2.948c0-1.627,1.32-2.947,2.948-2.947S9.171,23.271,9.171,24.898z M7.518,24.898 c0-0.711-0.58-1.291-1.292-1.291c-0.713,0-1.293,0.58-1.293,1.291c0,0.713,0.58,1.293,1.293,1.293S7.518,25.611,7.518,24.898z M36.055,24.898c0,1.631-1.319,2.948-2.948,2.948c-1.628,0-2.946-1.319-2.946-2.948c0-1.627,1.318-2.947,2.946-2.947 C34.735,21.952,36.055,23.271,36.055,24.898z M34.398,24.898c0-0.711-0.578-1.291-1.291-1.291c-0.711,0-1.291,0.58-1.291,1.291 c0,0.713,0.58,1.293,1.291,1.293C33.82,26.191,34.399,25.611,34.398,24.898z M9.823,26.137h20.25v-0.965H9.823 C9.823,25.172,9.823,26.137,9.823,26.137z M1.2,20.966h1.524v-0.045H1.2V20.966z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Maxi Taxis</h3>
                        <p class="vibe-service-card__text">
                            Perfect for groups of 5+ passengers. Split the fare and save!
                        </p>
                        <span class="vibe-service-card__tag">Groups</span>
                        <a href="#book" class="vibe-service-card__cta book">Book a Maxi Taxi →</a>
                    </article>
                    <article class="vibe-service-card vibe-service-card--featured" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__badge" aria-hidden="true">
                            ★ Most Booked
                        </div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" />
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Airport Transfers</h3>
                        <p class="vibe-service-card__text">
                            On-time pickups & drop-offs to all Perth Airport terminals
                            (T1-T4).
                        </p>
                        <a href="#book" class="vibe-service-card__cta vibe-service-card__cta--featured book">Book
                            Airport Transfer →</a>
                    </article>
                    <article class="vibe-service-card" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg fill="currentColor" version="1.1" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 512 512" xmlns:xlink="http://www.w3.org/1999/xlink"
                                enable-background="new 0 0 512 512">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <g>
                                        <path
                                            d="m497,381.2c-6.7-9-19.5-10.9-28.6-4.2l-8.1,6.1-41-75.2c-3.6-6.6-10.5-10.6-17.9-10.6h-165.7v-122.2h99.7c11.3,0 20.4-9.1 20.4-20.4 0-11.3-9.1-20.4-20.4-20.4h-99.7v-10.5c22.2-8.3 38.1-29.6 38.1-54.6 0-32.1-26.3-58.2-58.5-58.2-32.3,0-58.5,26.1-58.5,58.2 0,25 15.9,46.3 38.1,54.6v10.5c-101.5,0.4-183.9,82.5-183.9,183.3 0,101.1 82.8,183.4 184.6,183.4 94.8,0 173.2-71.4 183.5-162.9h10.1l46.5,85.2c2.8,5.2 7.8,8.9 13.6,10.2 1.5,0.3 9.1,2 16.6-3.6l27-20.1c8.9-6.8 10.8-19.5 4.1-28.6zm-281.7-329.4c9.8-1.42109e-14 17.7,7.8 17.7,17.4 0,9.6-7.9,17.4-17.7,17.4-9.8,0-17.7-7.8-17.7-17.4-2.84217e-14-9.6 8-17.4 17.7-17.4zm-19.7,408.4c-79.3,0-143.8-63.9-143.8-142.5 0-78.4 64.1-142.1 143.1-142.5v142.5c0,11.3 9.1,20.4 20.4,20.4h122.6c-10,68.9-70,122.1-142.3,122.1z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Wheelchair Accessible</h3>
                        <p class="vibe-service-card__text">
                            Fully equipped transport for passengers with mobility needs.
                        </p>
                        <a href="#book" class="vibe-service-card__cta book">Book Accessible Taxi →</a>
                    </article>
                    <article class="vibe-service-card" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg version="1.1" id="Icons" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve"
                                fill="currentColor">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <path class="st0"
                                        d="M20,8V3h7c1.1,0,2,0.9,2,2v22c0,1.1-0.9,2-2,2H5c-1.1,0-2-0.9-2-2V5c0-1.1,0.9-2,2-2h7v5H20z">
                                    </path>
                                    <line class="st0" x1="12" y1="21" x2="12" y2="14"></line>
                                    <polyline class="st0" points="14,16.1 12,14 10,16.1 "></polyline>
                                    <line class="st0" x1="20" y1="21" x2="20" y2="14"></line>
                                    <polyline class="st0" points="22,16.1 20,14 18,16.1 "></polyline>
                                    <line class="st0" x1="11" y1="24" x2="21" y2="24"></line>
                                    <line class="st0" x1="20" y1="3" x2="12" y2="3"></line>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Parcel Delivery</h3>
                        <p class="vibe-service-card__text">
                            Fast and secure courier service for urgent documents and
                            packages.
                        </p>
                        <a href="#book" class="vibe-service-card__cta book">Send a Parcel →</a>
                    </article>
                    <article class="vibe-service-card vibe-service-card--premium" role="listitem">
                        <div class="vibe-service-card__glow" aria-hidden="true"></div>
                        <div class="vibe-service-card__badge" aria-hidden="true">
                            ★ Premium
                        </div>
                        <div class="vibe-service-card__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polygon
                                    points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                        </div>
                        <h3 class="vibe-service-card__title">Silver Service</h3>
                        <p class="vibe-service-card__text">
                            Luxury vehicles with top-rated professional chauffeurs for VIP
                            travel.
                        </p>
                        <a href="#book" class="vibe-service-card__cta vibe-service-card__cta--premium book">Book VIP
                            Chauffeur →</a>
                    </article>
                </div>
            </div>
        </section>
    </div>

    <div id="why-us">
        <section class="vibe-why-bento" aria-labelledby="why-heading">
            <div class="vibe-why-bento__container">
                <header class="vibe-why-bento__header">
                    <div class="vibe-why-bento__label">
                        <span class="vibe-why-bento__label-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                        </span>
                        Why Choose Us
                    </div>
                    <h2 id="why-heading" class="vibe-why-bento__heading">
                        Why Perth Trusts
                        <span class="vibe-why-bento__heading-highlight"><?php echo $brandShort; ?></span>
                    </h2>
                </header>
                <div class="vibe-bento-grid vibe-bento-grid--v2">
                    <div class="vibe-bento-card vibe-bento-card--feature">
                        <div class="vibe-bento-card__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </div>
                        <h3 class="vibe-bento-card__title">Always On Time</h3>
                        <p class="vibe-bento-card__text">
                            We value your time. Our drivers arrive promptly, every single
                            time.
                        </p>
                    </div>
                    <div class="vibe-bento-card vibe-bento-card--feature">
                        <div class="vibe-bento-card__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="12" y1="1" x2="12" y2="23" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                        </div>
                        <h3 class="vibe-bento-card__title">Transparent Pricing</h3>
                        <p class="vibe-bento-card__text">
                            No hidden costs. Regulated fares with complete peace of mind.
                        </p>
                    </div>
                    <div class="vibe-bento-card vibe-bento-card--feature">
                        <div class="vibe-bento-card__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <h3 class="vibe-bento-card__title">Local Experts</h3>
                        <p class="vibe-bento-card__text">
                            Our drivers know Perth inside out, ensuring the fastest
                            routes.
                        </p>
                    </div>
                    <div class="vibe-bento-card vibe-bento-card--wide vibe-bento-card--highlight">
                        <div class="vibe-bento-card__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="vibe-bento-card__wide-content">
                            <h3 class="vibe-bento-card__title">
                                Your Safety, Our Priority
                            </h3>
                            <p class="vibe-bento-card__text">
                                All drivers are licensed, police-vetted, and professionally
                                trained. Fully insured fleet with GPS tracking on every
                                ride.
                            </p>
                        </div>
                    </div>
                    <div class="vibe-bento-card vibe-bento-card--feature">
                        <div class="vibe-bento-card__icon" aria-hidden="true">
                            <svg fill="currentColor" width="28" height="28" version="1.1" id="Capa_3"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                viewBox="0 0 98.967 98.967" xml:space="preserve">
                                <g class="svg-bg-carrier" stroke-width="0"></g>
                                <g class="svg-tracer-carrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g class="svg-icon-carrier">
                                    <g>
                                        <g>
                                            <path
                                                d="M17.275,52.156c-4.124,0-7.468,3.343-7.468,7.468c0,0.318,0.026,0.631,0.066,0.938c0.463,3.681,3.596,6.528,7.401,6.528 c3.908,0,7.112-3.004,7.437-6.83c0.017-0.209,0.031-0.422,0.031-0.637C24.743,55.499,21.4,52.156,17.275,52.156z M13.537,56.81 l1.522,1.523c-0.118,0.203-0.211,0.422-0.271,0.656h-2.146C12.752,58.177,13.063,57.435,13.537,56.81z M12.632,60.282h2.163 c0.061,0.23,0.151,0.448,0.271,0.648l-1.526,1.525C13.067,61.835,12.749,61.093,12.632,60.282z M16.629,64.263 c-0.809-0.113-1.544-0.43-2.166-0.899l1.518-1.519c0.2,0.117,0.419,0.203,0.648,0.263V64.263z M16.629,57.14 c-0.235,0.062-0.455,0.154-0.66,0.275l-1.521-1.521c0.625-0.475,1.367-0.789,2.181-0.902V57.14z M17.922,54.99 c0.814,0.113,1.557,0.429,2.181,0.903l-1.52,1.521c-0.204-0.121-0.426-0.213-0.66-0.275L17.922,54.99L17.922,54.99z M17.922,64.261v-2.152c0.23-0.061,0.447-0.146,0.647-0.264l1.519,1.519C19.466,63.833,18.73,64.148,17.922,64.261z M21.014,62.462l-1.531-1.533c0.12-0.201,0.217-0.416,0.278-0.646h2.146C21.793,61.091,21.488,61.839,21.014,62.462z M19.764,58.989c-0.061-0.234-0.153-0.453-0.271-0.656l1.524-1.523c0.471,0.625,0.782,1.367,0.894,2.18H19.764z">
                                            </path>
                                            <path
                                                d="M79.284,52.156c-4.124,0-7.468,3.343-7.468,7.468c0,0.318,0.026,0.631,0.066,0.938c0.463,3.681,3.596,6.528,7.4,6.528 c3.908,0,7.112-3.004,7.438-6.83c0.017-0.209,0.031-0.422,0.031-0.637C86.753,55.499,83.409,52.156,79.284,52.156z M75.546,56.81 l1.521,1.523c-0.118,0.203-0.211,0.422-0.271,0.656H74.65C74.761,58.177,75.072,57.435,75.546,56.81z M74.642,60.282h2.163 c0.061,0.23,0.151,0.448,0.271,0.648l-1.525,1.525C75.076,61.835,74.757,61.093,74.642,60.282z M78.638,64.263 c-0.809-0.113-1.544-0.43-2.166-0.899l1.518-1.519c0.2,0.117,0.419,0.203,0.648,0.263V64.263z M78.638,57.14 c-0.235,0.062-0.455,0.154-0.66,0.275l-1.521-1.521c0.625-0.475,1.366-0.789,2.181-0.902V57.14z M79.932,54.99 c0.814,0.113,1.557,0.429,2.181,0.903l-1.521,1.521c-0.204-0.121-0.426-0.215-0.66-0.275V54.99z M79.932,64.261v-2.152 c0.23-0.061,0.447-0.146,0.647-0.264l1.519,1.519C81.476,63.833,80.739,64.148,79.932,64.261z M83.023,62.462l-1.531-1.531 c0.12-0.202,0.218-0.416,0.278-0.647h2.146C83.802,61.091,83.498,61.839,83.023,62.462z M81.773,58.989 c-0.061-0.234-0.152-0.453-0.271-0.656l1.523-1.523c0.472,0.625,0.782,1.367,0.895,2.18H81.773z">
                                            </path>
                                            <path
                                                d="M97.216,48.29v-5.526c0-0.889-0.646-1.642-1.524-1.779c-2.107-0.33-5.842-0.953-7.52-1.47 c-2.406-0.742-11.702-4.678-14.921-5.417c-3.22-0.739-17.738-4.685-31.643,0.135c-2.353,0.815-12.938,5.875-19.162,8.506 c-1.833,0.04-19.976,3.822-20.942,6.414c-0.966,2.593-1.269,3.851-1.447,4.509c-0.178,0.658,0,3.807,1.348,6 c1.374,0.777,4.019,1.299,7.077,1.649c-0.035-0.187-0.073-0.371-0.097-0.56c-0.053-0.404-0.078-0.773-0.078-1.125 c0-4.945,4.022-8.969,8.968-8.969s8.968,4.023,8.968,8.969c0,0.254-0.017,0.506-0.036,0.754c-0.047,0.555-0.147,1.094-0.292,1.613 c0.007,0,0.024,0,0.024,0l44.516-0.896c-0.02-0.115-0.046-0.229-0.061-0.346c-0.053-0.402-0.078-0.772-0.078-1.125 c0-4.945,4.022-8.968,8.968-8.968c4.946,0,8.969,4.022,8.969,8.968c0,0.019-0.002,0.035-0.003,0.053l0.19-0.016l7.611-1.433 c0,0,2.915-1.552,2.915-5.822C98.967,49.56,97.216,48.29,97.216,48.29z M53.057,43.051L36.432,43.56 c0.306-2.491-1.169-3.05-1.169-3.05c6.609-5.999,19.929-6.202,19.929-6.202L53.057,43.051z M71.715,42.29l-15.15,0.509l1.373-8.49 c7.83-0.102,12.303,1.626,12.303,1.626l2.237,3.61L71.715,42.29z M80.256,42.238h-4.221l-4.22-5.795 c3.166,1.26,5.7,2.502,7.209,3.287C79.94,40.206,80.44,41.223,80.256,42.238z">
                                            </path>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <h3 class="vibe-bento-card__title">Clean Vehicles</h3>
                        <p class="vibe-bento-card__text">
                            Spotless, sanitized cars. We take pride in our fleet's
                            cleanliness.
                        </p>
                    </div>
                    <div class="vibe-bento-card vibe-bento-card--cta">
                        <div class="vibe-bento-card__cta-content">
                            <span class="vibe-bento-card__cta-text">Ready for a smooth ride?</span>
                            <a href="#book" class="vibe-bento-card__cta-button book">
                                Book Your Ride
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="vibe-bento-card vibe-bento-card--reviews">
                        <div class="vibe-reviews-carousel" aria-label="Customer reviews">
                            <div class="vibe-reviews-track">
                                <div class="vibe-review">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Best taxi service in Perth! Always on time and super
                                        friendly drivers. Highly recommend!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Sarah M.</span>
                                        <span class="vibe-review__location">Subiaco</span>
                                    </div>
                                </div>
                                <div class="vibe-review">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Used <?php echo $brandShort; ?> for my airport transfer. Driver was waiting
                                        right on time. Very professional service."
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">James K.</span>
                                        <span class="vibe-review__location">Fremantle</span>
                                    </div>
                                </div>
                                <div class="vibe-review">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Clean car, polite driver, fair price. What more could
                                        you ask for? My go-to taxi service now."
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Michelle L.</span>
                                        <span class="vibe-review__location">Perth CBD</span>
                                    </div>
                                </div>
                                <div class="vibe-review">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Booked a maxi taxi for our group. Driver was fantastic
                                        and helped with all our luggage!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">David R.</span>
                                        <span class="vibe-review__location">Scarborough</span>
                                    </div>
                                </div>
                                <div class="vibe-review">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Late night pickup was seamless. Felt safe the entire
                                        journey. Thank you <?php echo $brandShort; ?>!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Emma T.</span>
                                        <span class="vibe-review__location">Northbridge</span>
                                    </div>
                                </div>
                                <div class="vibe-review">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "The driver knew exactly the fastest route. Got me to my
                                        meeting 10 minutes early!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Tom W.</span>
                                        <span class="vibe-review__location">West Perth</span>
                                    </div>
                                </div>
                                <div class="vibe-review" aria-hidden="true">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Best taxi service in Perth! Always on time and super
                                        friendly drivers. Highly recommend!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Sarah M.</span>
                                        <span class="vibe-review__location">Subiaco</span>
                                    </div>
                                </div>
                                <div class="vibe-review" aria-hidden="true">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Used <?php echo $brandShort; ?> for my airport transfer. Driver was waiting
                                        right on time. Very professional service."
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">James K.</span>
                                        <span class="vibe-review__location">Fremantle</span>
                                    </div>
                                </div>
                                <div class="vibe-review" aria-hidden="true">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Clean car, polite driver, fair price. What more could
                                        you ask for? My go-to taxi service now."
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Michelle L.</span>
                                        <span class="vibe-review__location">Perth CBD</span>
                                    </div>
                                </div>
                                <div class="vibe-review" aria-hidden="true">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Booked a maxi taxi for our group. Driver was fantastic
                                        and helped with all our luggage!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">David R.</span>
                                        <span class="vibe-review__location">Scarborough</span>
                                    </div>
                                </div>
                                <div class="vibe-review" aria-hidden="true">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "Late night pickup was seamless. Felt safe the entire
                                        journey. Thank you <?php echo $brandShort; ?>!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Emma T.</span>
                                        <span class="vibe-review__location">Northbridge</span>
                                    </div>
                                </div>
                                <div class="vibe-review" aria-hidden="true">
                                    <div class="vibe-review__stars">★★★★★</div>
                                    <p class="vibe-review__quote">
                                        "The driver knew exactly the fastest route. Got me to my
                                        meeting 10 minutes early!"
                                    </p>
                                    <div class="vibe-review__author">
                                        <span class="vibe-review__name">Tom W.</span>
                                        <span class="vibe-review__location">West Perth</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="vibe-reviews-label">
                            <span class="vibe-reviews-label__text">Trusted by 10,000+ happy customers</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="aboriginal">
        <section class="vibe-aboriginal-support" aria-label="Aboriginal Cultural Support">
            <div class="vibe-aboriginal-abstract vibe-aboriginal-abstract--top-left" aria-hidden="true">
                <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <!-- Concentric dotted circles (Meeting Place) -->
                    <circle cx="100" cy="100" r="15" fill="var(--vibe-yellow)" />
                    <circle cx="100" cy="100" r="35" fill="none" stroke="#CC0000" stroke-width="6"
                        stroke-dasharray="6 12" stroke-linecap="round" />
                    <circle cx="100" cy="100" r="55" fill="none" stroke="var(--vibe-yellow)" stroke-width="8"
                        stroke-dasharray="8 16" stroke-linecap="round" />
                    <circle cx="100" cy="100" r="75" fill="none" stroke="var(--pure-white)" stroke-width="5"
                        stroke-dasharray="5 15" stroke-linecap="round" opacity="0.6" />
                    <circle cx="100" cy="100" r="95" fill="none" stroke="#CC0000" stroke-width="10"
                        stroke-dasharray="10 20" stroke-linecap="round" />
                </svg>
            </div>
            <div class="vibe-aboriginal-abstract vibe-aboriginal-abstract--bottom-right" aria-hidden="true">
                <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <!-- Journey Lines and Water / Sand tracks -->
                    <path d="M 0 50 Q 50 0, 100 50 T 200 50" fill="none" stroke="var(--vibe-yellow)" stroke-width="8"
                        stroke-dasharray="8 16" stroke-linecap="round" />
                    <path d="M 0 90 Q 50 40, 100 90 T 200 90" fill="none" stroke="#CC0000" stroke-width="10"
                        stroke-dasharray="10 20" stroke-linecap="round" />
                    <path d="M 0 130 Q 50 80, 100 130 T 200 130" fill="none" stroke="var(--pure-white)" stroke-width="6"
                        stroke-dasharray="6 15" stroke-linecap="round" opacity="0.7" />
                    <path d="M 0 170 Q 50 120, 100 170 T 200 170" fill="none" stroke="var(--vibe-yellow)"
                        stroke-width="8" stroke-dasharray="8 16" stroke-linecap="round" opacity="0.5" />
                </svg>
            </div>
            <div class="vibe-aboriginal-support__container">
                <div class="vibe-aboriginal-support__visual">
                    <div class="vibe-aboriginal-support__logo-box">
                        <span class="vibe-aboriginal-support__logo-text"><?php echo strtoupper($brandShort); ?></span>
                    </div>
                    <div class="vibe-aboriginal-support__divider"></div>
                    <div class="vibe-aboriginal-support__flag-wrapper" aria-label="Aboriginal Flag">
                        <svg viewBox="0 0 300 200" width="100" height="66" xmlns="http://www.w3.org/2000/svg"
                            class="vibe-aboriginal-support__flag">
                            <rect width="300" height="100" fill="#000000" />
                            <rect y="100" width="300" height="100" fill="#CC0000" />
                            <circle cx="150" cy="100" r="45" fill="#FFCC00" />
                        </svg>
                    </div>
                </div>
                <div class="vibe-aboriginal-support__content">
                    <div class="vibe-aboriginal-support__badge">
                        <span class="vibe-aboriginal-support__badge-icon">🤝</span>
                        <span>Respect & Recognition</span>
                    </div>
                    <h2 class="vibe-aboriginal-support__heading">
                        We Proudly Support
                        <span class="vibe-aboriginal-support__heading-highlight">Aboriginal Culture</span>
                    </h2>
                    <p class="vibe-aboriginal-support__text">
                        <?php echo $brandShort; ?> respectfully acknowledges the Traditional Custodians
                        of the land on which we operate. We pay our respects to Elders
                        past, present, and emerging, and celebrate the rich, continuous
                        culture of Aboriginal and Torres Strait Islander peoples across
                        Australia.
                    </p>
                </div>
            </div>
        </section>
    </div>

    <div id="hire">
        <section class="vibe-hire-lease" aria-labelledby="hire-lease-heading">
            <div class="vibe-hire-lease__orb vibe-hire-lease__orb--1" aria-hidden="true"></div>
            <div class="vibe-hire-lease__orb vibe-hire-lease__orb--2" aria-hidden="true"></div>
            <div class="vibe-hire-lease__container">
                <div class="vibe-hire-lease__content">
                    <div class="vibe-hire-lease__badge">
                        <span class="vibe-hire-lease__badge-icon">⏱️</span>
                        <span>Flexible Booking Options</span>
                    </div>
                    <h2 id="hire-lease-heading" class="vibe-hire-lease__heading">
                        Need a Car for
                        <span class="vibe-hire-lease__heading-highlight">Hire, Lease,</span><br />or Hourly?
                    </h2>
                    <p class="vibe-hire-lease__text">
                        Whether you need a vehicle for a few hours, a full day, or an
                        extended lease, we offer premium vehicles tailored to your
                        specific needs. Experience flexibility and comfort with our
                        customized booking solutions.
                    </p>
                    <ul class="vibe-hire-lease__features">
                        <li>
                            <span class="vibe-hire-lease__check">✓</span> Hourly Bookings
                            for Custom Trips
                        </li>
                        <li>
                            <span class="vibe-hire-lease__check">✓</span> Short & Long
                            Term Lease Options
                        </li>
                        <li>
                            <span class="vibe-hire-lease__check">✓</span> Corporate &
                            Private Premium Hire
                        </li>
                    </ul>
                    <a href="contact.php" class="vibe-btn-primary vibe-hire-lease__btn">
                        Contact Us Today
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
                <div class="vibe-hire-lease__visual">
                    <div class="vibe-hire-lease__glass-card">
                        <div class="vibe-hire-lease__glass-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                <path d="M12 16v-4"></path>
                                <path d="M8 12h8"></path>
                            </svg>
                        </div>
                        <div class="vibe-hire-lease__glass-text">
                            <strong>Custom Packages</strong>
                            <span>Available 24/7 for any duration</span>
                        </div>
                    </div>
                    <div class="vibe-hire-lease__glass-card vibe-hire-lease__glass-card--secondary">
                        <div class="vibe-hire-lease__glass-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                        </div>
                        <div class="vibe-hire-lease__glass-text">
                            <strong>Business & Personal</strong>
                            <span>Flexible terms to suit your needs</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="cta">
        <section class="vibe-cta-premium" aria-labelledby="cta-heading">
            <div class="vibe-taxi-band vibe-taxi-band--top" aria-hidden="true"></div>
            <div class="vibe-cta-premium__inner">
                <div class="vibe-cta-premium__glow vibe-cta-premium__glow--1" aria-hidden="true"></div>
                <div class="vibe-cta-premium__glow vibe-cta-premium__glow--2" aria-hidden="true"></div>
                <div class="vibe-cta-premium__container">
                    <div class="vibe-cta-premium__badge">
                        <span class="vibe-cta-premium__badge-pulse"></span>
                        <span class="vibe-cta-premium__badge-icon">🚖</span>
                        <span>Ready to Ride?</span>
                    </div>
                    <h2 id="cta-heading" class="vibe-cta-premium__heading">
                        Book Your
                        <span class="vibe-cta-premium__heading-highlight">Perth Taxi</span>
                        Now
                    </h2>
                    <p class="vibe-cta-premium__text">
                        Available 24/7 for airport transfers, city rides, and more.
                    </p>
                    <a href="tel:<?php echo $number; ?>" class="vibe-cta-premium__phone" aria-label="Call <?php echo $brandShort; ?> at <?php echo $number; ?>">
                        <span class="vibe-cta-premium__phone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </span>
                        <span class="vibe-cta-premium__phone-number"><?php echo $number; ?></span>
                    </a>
                    <div class="vibe-cta-premium__divider">
                        <span class="vibe-cta-premium__divider-line"></span>
                        <span class="vibe-cta-premium__divider-text">or book online</span>
                        <span class="vibe-cta-premium__divider-line"></span>
                    </div>
                    <div class="vibe-cta-premium__buttons">
                        <a href="#book" class="vibe-cta-premium__btn vibe-cta-premium__btn--primary book">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                                <path d="M9 16l2 2 4-4" />
                            </svg>
                            BOOK NOW
                        </a>
                        <a href="contact.php" class="vibe-cta-premium__btn vibe-cta-premium__btn--secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <line x1="12" y1="1" x2="12" y2="23" />
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                            </svg>
                            GET QUOTE
                        </a>
                    </div>
                    <div class="vibe-cta-premium__trust">
                        <div class="vibe-cta-premium__trust-item">
                            <span class="vibe-cta-premium__trust-check">✓</span>
                            Licensed & Insured
                        </div>
                        <div class="vibe-cta-premium__trust-item">
                            <span class="vibe-cta-premium__trust-check">✓</span>
                            Fixed Pricing
                        </div>
                        <div class="vibe-cta-premium__trust-item">
                            <span class="vibe-cta-premium__trust-check">✓</span>
                            24/7 Support
                        </div>
                    </div>
                </div>
            </div>
            <div class="vibe-taxi-band vibe-taxi-band--bottom" aria-hidden="true"></div>
        </section>
    </div>

</main>

<?php include 'includes/footer.php'; ?>