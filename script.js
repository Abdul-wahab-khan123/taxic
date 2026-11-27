/**
 * Perth Vibe Taxis - Core Application Logic
 * Clean, lightweight, dependency-free JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Header scroll state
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

  // 2. Mobile drawer navigation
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

  // 3. Search modal overlay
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

  // 4. Booking popup modal ("Book a Taxi in Seconds")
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

  // Escape key closes open overlays
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMobileMenu();
      closeSearch();
      closeBookingModal();
      if (joinchatBox) joinchatBox.classList.remove('open');
    }
  });

  // 5. Hero background 4-slide Ken Burns carousel (8-second rotation)
  const heroSlides = document.querySelectorAll('.vibe-hero__slide');
  if (heroSlides.length > 0) {
    let currentSlide = 0;
    setInterval(() => {
      heroSlides[currentSlide].classList.remove('active');
      currentSlide = (currentSlide + 1) % heroSlides.length;
      heroSlides[currentSlide].classList.add('active');
    }, 8000);
  }

  // 6. Service card click pre-selects vehicle type in booking modal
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

  // 7. Booking submission (Demo Mode - Simulates booking without calling real operator)
  window.handleBookingSubmit = function(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector('button[type="submit"]');
    const notice = document.getElementById('booking-status-notice');

    const pickup = form.querySelector('input[placeholder*="Pickup"]')?.value || '';
    const dropoff = form.querySelector('input[placeholder*="Dropoff"]')?.value || '';
    const vehicle = form.querySelector('.booking-field-select')?.value || 'Taxi';
    const phone = form.querySelector('input[type="tel"]')?.value || '';
    const name = form.querySelector('input[placeholder*="John"]')?.value || 'Guest';

    btn.innerHTML = 'PROCESSING BOOKING...';
    btn.disabled = true;

    setTimeout(() => {
      if (notice) {
        notice.style.display = 'block';
        notice.innerHTML = '<strong>Trip Details Prepared (Demo Mode)</strong><br>In this demo version, bookings are simulated. Demo Phone: <a href="tel:00000000" style="color: var(--vibe-yellow); text-decoration: underline;">00000000</a>.';
      }
      btn.innerHTML = 'DEMO BOOKING SUBMITTED ✓';
      btn.disabled = false;
    }, 600);
  };

  // 8. Joinchat WhatsApp Floating Button & Popup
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

  // 9. Contact form submission handler (Demo Mode)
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
      setTimeout(() => {
        if (statusNotice) {
          statusNotice.style.display = 'block';
          statusNotice.innerHTML = '<strong>Message Received (Demo Mode)</strong><br>Thank you for getting in touch! In this demo preview, inquiries are safely simulated. Demo Phone: <a href="tel:00000000" style="color: var(--vibe-yellow); text-decoration: underline;">00000000</a>.';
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
