/**
 * Perth Vibe Taxis - Core Application Logic
 * Clean, lightweight, dependency-free JavaScript
 * Centralized configuration driven via window.SITE_CONFIG
 */

document.addEventListener('DOMContentLoaded', () => {
  const config = window.SITE_CONFIG || {};

  // ==========================================================================
  // 1. Centralized Configuration Binding & Demo Safety Handlers
  // ==========================================================================
  function applySiteConfig() {
    if (!window.SITE_CONFIG) return;

    // Apply text content
    document.querySelectorAll('[data-config]').forEach(el => {
      const key = el.getAttribute('data-config');
      if (config[key] !== undefined) {
        el.textContent = config[key];
      }
    });

    // Apply link hrefs
    document.querySelectorAll('[data-config-link]').forEach(el => {
      const type = el.getAttribute('data-config-link');
      if (type === 'tel' && config.phone) {
        el.setAttribute('href', `tel:${config.phone}`);
      } else if (type === 'mailto' && config.email) {
        el.setAttribute('href', `mailto:${config.email}`);
      } else if (type === 'whatsapp' && config.whatsappNumber) {
        el.setAttribute('href', `https://wa.me/${config.whatsappNumber}`);
      } else if (type === 'developerUrl' && config.developerUrl) {
        el.setAttribute('href', config.developerUrl);
      } else if (config.socialLinks && config.socialLinks[type]) {
        el.setAttribute('href', config.socialLinks[type]);
      }
    });

    // Intercept telephone and WhatsApp links in demo mode to prevent accidental real actions
    if (config.isDemoMode || config.phone === '00000000') {
      document.querySelectorAll('a[href^="tel:"], a[href*="wa.me"]').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          const isWhatsApp = link.href.includes('wa.me');
          const notice = isWhatsApp ? config.demoNoticeWhatsApp : config.demoNoticePhone;
          showDemoToast(notice || 'Demo Mode: Actions are safely disabled for placeholder contact details.');
        });
      });
    }
  }

  // Elegant, non-intrusive Toast Notification for Demo Actions
  function showDemoToast(message) {
    let toast = document.getElementById('vibe-demo-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'vibe-demo-toast';
      toast.style.cssText = `
        position: fixed;
        bottom: 90px;
        left: 50%;
        transform: translateX(-50%) translateY(20px);
        background: #181b1f;
        color: #ffffff;
        border: 1px solid #F7C719;
        padding: 12px 24px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 500;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        z-index: 10000;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease, transform 0.3s ease;
        max-width: 90%;
        text-align: center;
        line-height: 1.4;
      `;
      document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.style.opacity = '1';
    toast.style.transform = 'translateX(-50%) translateY(0)';

    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(-50%) translateY(20px)';
    }, 3500);
  }

  applySiteConfig();

  // ==========================================================================
  // 2. Header Scroll State
  // ==========================================================================
  const header = document.getElementById('site-header');
  if (header) {
    const handleScroll = () => {
      if (window.scrollY > 30) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
  }

  // ==========================================================================
  // 3. Mobile Navigation Drawer
  // ==========================================================================
  const mobileToggle = document.getElementById('mobile-toggle');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const mobileOverlay = document.getElementById('mobile-overlay');
  const mobileClose = document.getElementById('mobile-close');
  const mobileLinks = document.querySelectorAll('.mobile-link');

  function openMobileMenu() {
    if (mobileDrawer) mobileDrawer.classList.add('open');
    if (mobileOverlay) mobileOverlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeMobileMenu() {
    if (mobileDrawer) mobileDrawer.classList.remove('open');
    if (mobileOverlay) mobileOverlay.classList.remove('open');
    document.body.style.overflow = '';
  }

  if (mobileToggle) mobileToggle.addEventListener('click', openMobileMenu);
  if (mobileClose) mobileClose.addEventListener('click', closeMobileMenu);
  if (mobileOverlay) mobileOverlay.addEventListener('click', closeMobileMenu);

  mobileLinks.forEach(link => {
    link.addEventListener('click', closeMobileMenu);
  });

  // ==========================================================================
  // 4. Search Modal Overlay
  // ==========================================================================
  const searchTrigger = document.getElementById('search-trigger');
  const searchModal = document.getElementById('search-modal');
  const searchClose = document.getElementById('search-close');

  function openSearch() {
    if (searchModal) {
      searchModal.classList.add('open');
      const input = searchModal.querySelector('input');
      if (input) input.focus();
    }
  }

  function closeSearch() {
    if (searchModal) searchModal.classList.remove('open');
  }

  if (searchTrigger) searchTrigger.addEventListener('click', openSearch);
  if (searchClose) searchClose.addEventListener('click', closeSearch);

  if (searchModal) {
    searchModal.addEventListener('click', (e) => {
      if (e.target === searchModal) closeSearch();
    });
  }

  // ==========================================================================
  // 5. Booking Popup Modal ("Book a Taxi in Seconds")
  // ==========================================================================
  const bookingModal = document.getElementById('booking-modal');
  const bookingClose = document.getElementById('booking-close');
  const bookTriggers = document.querySelectorAll(
    '.book, a[href="#book"], .vibe-cta-book, .vibe-service-card__btn, .vibe-bento-card--cta a'
  );

  function openBookingModal(e) {
    if (e) e.preventDefault();
    closeMobileMenu();
    closeSearch();
    if (bookingModal) {
      bookingModal.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeBookingModal() {
    if (bookingModal) {
      bookingModal.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  bookTriggers.forEach(btn => {
    btn.addEventListener('click', openBookingModal);
  });

  if (bookingClose) {
    bookingClose.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      closeBookingModal();
    });
    bookingClose.addEventListener('touchend', (e) => {
      e.preventDefault();
      e.stopPropagation();
      closeBookingModal();
    });
  }

  if (bookingModal) {
    bookingModal.addEventListener('click', (e) => {
      if (e.target === bookingModal) closeBookingModal();
    });
  }

  // ==========================================================================
  // 6. Joinchat WhatsApp Floating Button & Popup Elements (Hoisted Safely)
  // ==========================================================================
  const joinchatBtn = document.getElementById('joinchat-btn');
  const joinchatBox = document.getElementById('joinchat-box');
  const joinchatClose = document.getElementById('joinchat-close');

  if (joinchatBtn && joinchatBox) {
    joinchatBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      joinchatBox.classList.toggle('open');
    });
  }

  if (joinchatClose && joinchatBox) {
    joinchatClose.addEventListener('click', (e) => {
      e.stopPropagation();
      joinchatBox.classList.remove('open');
    });
  }

  document.addEventListener('click', (e) => {
    if (joinchatBox && !joinchatBox.contains(e.target) && e.target !== joinchatBtn && !joinchatBtn?.contains(e.target)) {
      joinchatBox.classList.remove('open');
    }
  });

  // Global Escape Key Listener for all open overlays
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMobileMenu();
      closeSearch();
      closeBookingModal();
      if (joinchatBox) joinchatBox.classList.remove('open');
    }
  });

  // ==========================================================================
  // 7. Hero Background 4-Slide Ken Burns Carousel (8-Second Rotation)
  // ==========================================================================
  const heroSlides = document.querySelectorAll('.vibe-hero__slide');
  if (heroSlides.length > 0) {
    let currentSlide = 0;
    setInterval(() => {
      heroSlides[currentSlide].classList.remove('active');
      currentSlide = (currentSlide + 1) % heroSlides.length;
      heroSlides[currentSlide].classList.add('active');
    }, 8000);
  }

  // ==========================================================================
  // 8. Service Card Click Pre-selects Vehicle in Booking Modal
  // ==========================================================================
  document.querySelectorAll('.vibe-service-card__cta').forEach(btn => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.vibe-service-card');
      const title = card ? card.querySelector('.vibe-service-card__title') : null;
      if (title) {
        const titleText = title.textContent.toLowerCase();
        const select = document.querySelector('.booking-field-select');
        if (select) {
          if (titleText.includes('sedan')) select.value = 'sedan';
          else if (titleText.includes('suv')) select.value = 'suv';
          else if (titleText.includes('wagon')) select.value = 'wagon';
          else if (titleText.includes('maxi') && !titleText.includes('wheelchair')) select.value = 'maxi';
          else if (titleText.includes('wheelchair')) select.value = 'maxiwheelchair';
          else if (titleText.includes('parcel')) select.value = 'parcel';
        }
      }
    });
  });

  // ==========================================================================
  // 9. Booking Submission (Centralized Demo Mode)
  // ==========================================================================
  window.handleBookingSubmit = function(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector('button[type="submit"]');
    const notice = document.getElementById('booking-status-notice');

    btn.innerHTML = 'PROCESSING BOOKING...';
    btn.disabled = true;

    const displayPhone = (window.SITE_CONFIG && window.SITE_CONFIG.displayPhone) || '00000000';

    setTimeout(() => {
      if (notice) {
        notice.style.display = 'block';
        notice.innerHTML = `<strong>Trip Details Prepared (Demo Mode)</strong><br>In this demo version, bookings are simulated without sending real dispatch requests. Demo Phone: <a href="tel:${displayPhone}" style="color: var(--vibe-yellow); text-decoration: underline;">${displayPhone}</a>.`;
      }
      btn.innerHTML = 'DEMO BOOKING SUBMITTED ✓';
      btn.disabled = false;
    }, 600);
  };

  // ==========================================================================
  // 10. Contact Form Submission Handler (Centralized Demo Mode)
  // ==========================================================================
  const contactForm = document.getElementById('vibe-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const statusNotice = document.getElementById('contact-status-notice');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'SENDING MESSAGE...';
      }
      
      const displayPhone = (window.SITE_CONFIG && window.SITE_CONFIG.displayPhone) || '00000000';

      setTimeout(() => {
        if (statusNotice) {
          statusNotice.style.display = 'block';
          statusNotice.innerHTML = `<strong>Message Received (Demo Mode)</strong><br>Thank you for getting in touch! In this demo preview, inquiries are safely simulated. Demo Phone: <a href="tel:${displayPhone}" style="color: var(--vibe-yellow); text-decoration: underline;">${displayPhone}</a>.`;
        }
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'MESSAGE SENT ✓';
        }
        contactForm.reset();
      }, 600);
    });
  }
});
