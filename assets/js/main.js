/**
 * ==============================================================================
 * TEMA OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : assets/js/main.js
 * Deskripsi   : Core script responsif, navigasi mobile, accessibility
 * ==============================================================================
 */

document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  // --- 1. Mobile Drawer Navigation Toggle ---
  const mobileToggleBtn = document.getElementById('mobileNavToggle');
  const mobileDrawer = document.getElementById('mobileNavDrawer');
  const mobileOverlay = document.getElementById('mobileNavOverlay');
  const mobileCloseBtn = document.getElementById('mobileNavClose');

  function openMobileNav() {
    if (mobileDrawer && mobileOverlay) {
      mobileDrawer.classList.add('is-active');
      mobileOverlay.classList.add('is-active');
      document.body.style.overflow = 'hidden'; // cegah background scroll
    }
  }

  function closeMobileNav() {
    if (mobileDrawer && mobileOverlay) {
      mobileDrawer.classList.remove('is-active');
      mobileOverlay.classList.remove('is-active');
      document.body.style.overflow = '';
    }
  }

  if (mobileToggleBtn) {
    mobileToggleBtn.addEventListener('click', openMobileNav);
  }

  if (mobileCloseBtn) {
    mobileCloseBtn.addEventListener('click', closeMobileNav);
  }

  if (mobileOverlay) {
    mobileOverlay.addEventListener('click', closeMobileNav);
  }

  // --- 2. Mobile Submenu Accordion ---
  const mobileDropdownTriggers = document.querySelectorAll('.mobile-dropdown-toggle');
  mobileDropdownTriggers.forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      const parentLi = this.closest('li');
      const sublist = parentLi ? parentLi.querySelector('.mobile-nav-sublist') : null;
      if (sublist) {
        sublist.classList.toggle('is-open');
        const icon = this.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-chevron-down');
          icon.classList.toggle('fa-chevron-up');
        }
      }
    });
  });

  // --- 3. Keyboard Escape to close mobile menu ---
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeMobileNav();
    }
  });

  // --- 4. Running Ticker Pause on Focus for Accessibility ---
  const tickerTrack = document.querySelector('.ticker-track');
  if (tickerTrack) {
    tickerTrack.addEventListener('focusin', function () {
      this.style.animationPlayState = 'paused';
    });
    tickerTrack.addEventListener('focusout', function () {
      this.style.animationPlayState = 'running';
    });
  }

  // --- 5. Pop-up Modal Foto Pamong Desa Bumirejo ---
  const welcomeModal = document.getElementById('modalWelcomeBumirejo');
  const btnCloseFloating = document.getElementById('btnModalCloseFloating');
  const POPUP_STORAGE_KEY = 'bumirejo_welcome_popup_dismissed_until';

  function openWelcomeModal() {
    if (welcomeModal) {
      welcomeModal.classList.add('is-visible');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeWelcomeModal() {
    if (welcomeModal) {
      welcomeModal.classList.remove('is-visible');
      document.body.style.overflow = '';
    }
  }

  // Daftarkan ke window agar bisa dipanggil tombol/link mana pun
  window.openBumirejoWelcomeModal = openWelcomeModal;
  window.closeBumirejoWelcomeModal = closeWelcomeModal;

  // Listener tombol silang (X)
  if (btnCloseFloating) {
    btnCloseFloating.addEventListener('click', closeWelcomeModal);
  }

  // Juga dengarkan semua tombol dengan class .modal-welcome-close-btn
  const allCloseBtns = document.querySelectorAll('.modal-welcome-close-btn');
  allCloseBtns.forEach(function (btn) {
    btn.addEventListener('click', closeWelcomeModal);
  });

  // Klik di luar dialog (pada area backdrop semi-transparan) untuk menutup
  if (welcomeModal) {
    welcomeModal.addEventListener('click', function (e) {
      if (e.target === welcomeModal) {
        closeWelcomeModal();
      }
    });
  }

  // Tutup modal jika tombol Escape ditekan
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && welcomeModal && welcomeModal.classList.contains('is-visible')) {
      closeWelcomeModal();
    }
  });

  // Listener untuk seluruh elemen dengan atribut [data-open-modal="welcome"]
  const modalTriggers = document.querySelectorAll('[data-open-modal="welcome"]');
  modalTriggers.forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      openWelcomeModal();
    });
  });

  // Munculkan otomatis saat masuk ke web (Beranda Utama)
  if (welcomeModal) {
    const currentPath = window.location.pathname.toLowerCase();
    const isHomePage = currentPath.endsWith('index.php') || 
                       currentPath.endsWith('/') || 
                       currentPath === '';

    // Tampilkan otomatis di beranda setelah jeda halus 400ms
    if (isHomePage) {
      setTimeout(function () {
        openWelcomeModal();
      }, 400);
    }
  }
});

