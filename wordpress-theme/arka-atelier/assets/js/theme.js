(function () {
  'use strict';

  // 1. Dark / Light Mode Toggle
  var themeToggle = document.getElementById('ff-theme-toggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var isDark = document.documentElement.classList.toggle('dark');
      try {
        localStorage.setItem('ff_salon_theme', isDark ? 'dark' : 'light');
      } catch (e) {}
    });
  }

  // 2. Mobile Drawer
  var drawer = document.getElementById('ff-mobile-drawer');
  var openDrawerBtn = document.getElementById('ff-mobile-menu-open');
  var closeDrawerBtn = document.getElementById('ff-mobile-menu-close');

  if (drawer && openDrawerBtn) {
    openDrawerBtn.addEventListener('click', function () {
      drawer.hidden = false;
    });
  }
  if (drawer && closeDrawerBtn) {
    closeDrawerBtn.addEventListener('click', function () {
      drawer.hidden = true;
    });
  }
  if (drawer) {
    drawer.addEventListener('click', function (e) {
      if (e.target === drawer) {
        drawer.hidden = true;
      }
    });
  }

  // 3. Slide-Over WooCommerce Mini-Cart Drawer
  var miniCartDrawer = document.getElementById('ff-mini-cart-drawer');
  var openMiniCartBtn = document.getElementById('ff-open-mini-cart');
  var closeMiniCartBtn = document.getElementById('ff-mini-cart-close');

  function openMiniCart() {
    if (miniCartDrawer) miniCartDrawer.hidden = false;
  }
  function closeMiniCart() {
    if (miniCartDrawer) miniCartDrawer.hidden = true;
  }

  if (openMiniCartBtn) {
    openMiniCartBtn.addEventListener('click', openMiniCart);
  }
  if (closeMiniCartBtn) {
    closeMiniCartBtn.addEventListener('click', closeMiniCart);
  }
  if (miniCartDrawer) {
    miniCartDrawer.addEventListener('click', function (e) {
      if (e.target === miniCartDrawer) closeMiniCart();
    });
  }

  // Auto-open Mini-Cart when WooCommerce adds product via AJAX
  if (typeof window.jQuery !== 'undefined') {
    window.jQuery(document.body).on('added_to_cart', function () {
      openMiniCart();
    });
  }

  // 4. WooCommerce Quantity Stepper (+/- Buttons)
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ff-qty-btn');
    if (!btn) return;
    var wrapper = btn.closest('.quantity');
    if (!wrapper) return;
    var input = wrapper.querySelector('input.qty');
    if (!input) return;

    var current = parseFloat(input.value) || 0;
    var step = parseFloat(input.getAttribute('step')) || 1;
    var min = input.getAttribute('min') !== null && input.getAttribute('min') !== '' ? parseFloat(input.getAttribute('min')) : 0;
    var max = input.getAttribute('max') !== null && input.getAttribute('max') !== '' ? parseFloat(input.getAttribute('max')) : Infinity;

    if (btn.classList.contains('ff-qty-plus')) {
      input.value = Math.min(max, current + step);
    } else if (btn.classList.contains('ff-qty-minus')) {
      input.value = Math.max(min, current - step);
    }

    input.dispatchEvent(new Event('change', { bubbles: true }));
  });

  // 5. FAQ Accordion (supports Elementor previews too via delegation)
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.ff-faq-trigger');
    if (!btn) return;
    var item = btn.closest('.ff-faq-item');
    if (!item) return;
    var willOpen = !item.classList.contains('is-open');
    item.classList.toggle('is-open', willOpen);
    btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
  });

  // 6. Back to Top
  var backToTop = document.getElementById('ff-back-to-top');
  if (backToTop) {
    window.addEventListener(
      'scroll',
      function () {
        if (window.scrollY > 400) {
          backToTop.classList.add('is-visible');
        } else {
          backToTop.classList.remove('is-visible');
        }
      },
      { passive: true }
    );

    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // 7. Booking Modal + AJAX Submission
  var modal = document.getElementById('ff-booking-modal');
  var form = document.getElementById('ff-booking-form');
  var successBox = document.getElementById('ff-booking-success');
  var errorBox = document.getElementById('ff-booking-error');
  var refSpan = document.getElementById('ff-booking-ref');
  var serviceSelect = document.getElementById('ff-book-service');
  var submitBtn = document.getElementById('ff-booking-submit');

  function openBookingModal(preselectService) {
    if (!modal) return;
    if (drawer) drawer.hidden = true;
    if (form) form.hidden = false;
    if (successBox) successBox.hidden = true;
    if (errorBox) errorBox.hidden = true;
    if (preselectService && serviceSelect) {
      for (var i = 0; i < serviceSelect.options.length; i++) {
        if (serviceSelect.options[i].value === preselectService) {
          serviceSelect.selectedIndex = i;
          break;
        }
      }
    }
    modal.hidden = false;
  }

  function closeBookingModal() {
    if (modal) modal.hidden = true;
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-open-booking], .ff-open-booking, a[href="#booking"], a[href="#ff-booking"]');
    if (!trigger) return;
    if (trigger.tagName === 'A' || trigger.querySelector('a[href^="#"]')) {
      e.preventDefault();
    }
    var serviceNode = trigger.getAttribute('data-service') ? trigger : trigger.closest('[data-service]');
    openBookingModal(serviceNode ? serviceNode.getAttribute('data-service') : '');
  });

  var closeModalBtn = document.getElementById('ff-booking-close');
  var doneModalBtn = document.getElementById('ff-booking-done');
  if (closeModalBtn) closeModalBtn.addEventListener('click', closeBookingModal);
  if (doneModalBtn) doneModalBtn.addEventListener('click', closeBookingModal);
  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeBookingModal();
    });
  }

  if (form && typeof ffAtelierData !== 'undefined') {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (errorBox) errorBox.hidden = true;

      var formData = new FormData(form);
      formData.append('action', 'ff_submit_booking');
      formData.append('nonce', ffAtelierData.nonce);

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'در حال ثبت درخواست...';
      }

      fetch(ffAtelierData.ajaxUrl, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          if (data && data.success) {
            form.hidden = true;
            if (refSpan) refSpan.textContent = data.data.referenceCode;
            if (successBox) successBox.hidden = false;
            form.reset();
          } else {
            var msg = (data && data.data && data.data.message) || 'لطفاً اطلاعات را بررسی نمایید.';
            if (errorBox) {
              errorBox.textContent = msg;
              errorBox.hidden = false;
            }
          }
        })
        .catch(function () {
          if (errorBox) {
            errorBox.textContent = 'خطا در برقراری ارتباط با سرور وردپرس.';
            errorBox.hidden = false;
          }
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'ثبت درخواست نوبت';
          }
        });
    });
  }

  // 8. Standalone Booking Page Form (.ff-ajax-booking-form)
  var pageBookingForm = document.getElementById('ff-page-booking-form');
  if (pageBookingForm && typeof ffAtelierData !== 'undefined') {
    var pageSuccess = document.getElementById('ff-page-booking-success');
    var pageRef = document.getElementById('ff-page-booking-ref');
    var pageError = pageBookingForm.querySelector('.ff-page-booking-error');
    var pageSubmit = pageBookingForm.querySelector('button[type="submit"]');

    pageBookingForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (pageError) pageError.hidden = true;

      var formData = new FormData(pageBookingForm);
      formData.append('action', 'ff_submit_booking');
      formData.append('nonce', ffAtelierData.nonce);

      if (pageSubmit) {
        pageSubmit.disabled = true;
        pageSubmit.textContent = 'در حال ثبت درخواست...';
      }

      fetch(ffAtelierData.ajaxUrl, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          if (data && data.success) {
            pageBookingForm.hidden = true;
            if (pageRef) pageRef.textContent = data.data.referenceCode;
            if (pageSuccess) pageSuccess.hidden = false;
            pageBookingForm.reset();
          } else {
            var msg = (data && data.data && data.data.message) || 'لطفاً اطلاعات را بررسی نمایید.';
            if (pageError) {
              pageError.textContent = msg;
              pageError.hidden = false;
            }
          }
        })
        .catch(function () {
          if (pageError) {
            pageError.textContent = 'خطا در برقراری ارتباط با سرور وردپرس.';
            pageError.hidden = false;
          }
        })
        .finally(function () {
          if (pageSubmit) {
            pageSubmit.disabled = false;
            pageSubmit.textContent = 'ثبت درخواست نوبت';
          }
        });
    });
  }

  // 9. Copy to Clipboard Buttons (.ff-copy-btn)
  document.addEventListener('click', function (e) {
    var copyBtn = e.target.closest('.ff-copy-btn');
    if (!copyBtn) return;
    var text = copyBtn.getAttribute('data-copy');
    if (!text) return;

    var origText = copyBtn.getAttribute('data-orig-label') || copyBtn.textContent;
    copyBtn.setAttribute('data-orig-label', origText);

    function showCopied() {
      copyBtn.textContent = 'کپی شد';
      copyBtn.classList.add('is-copied');
      setTimeout(function () {
        copyBtn.textContent = origText;
        copyBtn.classList.remove('is-copied');
      }, 2000);
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(showCopied).catch(function () {});
    } else {
      var temp = document.createElement('textarea');
      temp.value = text;
      temp.style.position = 'fixed';
      temp.style.opacity = '0';
      document.body.appendChild(temp);
      temp.select();
      try {
        document.execCommand('copy');
        showCopied();
      } catch (err) {}
      document.body.removeChild(temp);
    }
  });

  // 10. RTL-Native Responsive Slider / Carousel Engine (.ff-slider)
  function initCarousel(slider) {
    if (!slider || slider.dataset.ffSliderInit === '1') return;
    slider.dataset.ffSliderInit = '1';

    var viewport = slider.querySelector('.ff-slider-viewport');
    var track = slider.querySelector('.ff-slider-track');
    var slides = track ? Array.prototype.slice.call(track.querySelectorAll('.ff-slider-slide')) : [];
    var prevBtn = slider.querySelector('.ff-slider-prev');
    var nextBtn = slider.querySelector('.ff-slider-next');
    var dotsWrap = slider.querySelector('.ff-slider-dots');
    var controlsWrap = slider.querySelector('.ff-slider-controls');

    if (!viewport || !track || slides.length === 0) return;

    var currentIndex = 0;
    var autoplayEnabled = slider.getAttribute('data-autoplay') === 'yes';
    var autoplaySpeed = parseInt(slider.getAttribute('data-autoplay-speed') || '4500', 10) || 4500;
    var autoplayTimer = null;

    function getGap() {
      var style = window.getComputedStyle(track);
      var gap = parseFloat(style.columnGap || style.gap || '24');
      return isNaN(gap) ? 24 : gap;
    }

    function getVisibleCount() {
      var vpWidth = viewport.getBoundingClientRect().width;
      var slideWidth = slides[0].getBoundingClientRect().width;
      if (!slideWidth || !vpWidth) return 1;
      var gap = getGap();
      return Math.max(1, Math.min(slides.length, Math.round((vpWidth + gap) / (slideWidth + gap))));
    }

    function getMaxIndex() {
      return Math.max(0, slides.length - getVisibleCount());
    }

    function rebuildDots() {
      if (!dotsWrap) return;
      var maxIdx = getMaxIndex();
      dotsWrap.innerHTML = '';
      if (maxIdx <= 0) return;
      for (var i = 0; i <= maxIdx; i++) {
        (function (idx) {
          var dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'ff-slider-dot' + (idx === currentIndex ? ' is-active' : '');
          dot.setAttribute('aria-label', 'اسلاید ' + (idx + 1));
          dot.addEventListener('click', function () {
            goTo(idx);
            restartAutoplay();
          });
          dotsWrap.appendChild(dot);
        })(i);
      }
    }

    function updatePosition() {
      var maxIdx = getMaxIndex();
      if (currentIndex > maxIdx) currentIndex = maxIdx;
      if (currentIndex < 0) currentIndex = 0;

      var slideWidth = slides[0].getBoundingClientRect().width;
      var gap = getGap();
      var step = slideWidth + gap;
      var isRtl = window.getComputedStyle(track).direction === 'rtl';
      var sign = isRtl ? 1 : -1;
      var offset = currentIndex * step * sign;

      track.style.transform = 'translate3d(' + offset + 'px, 0, 0)';

      if (controlsWrap) {
        controlsWrap.style.display = maxIdx === 0 ? 'none' : 'flex';
      }
      if (prevBtn) prevBtn.disabled = currentIndex <= 0;
      if (nextBtn) nextBtn.disabled = currentIndex >= maxIdx;

      if (dotsWrap) {
        var dots = dotsWrap.querySelectorAll('.ff-slider-dot');
        if (dots.length !== maxIdx + 1 && maxIdx > 0) {
          rebuildDots();
          dots = dotsWrap.querySelectorAll('.ff-slider-dot');
        }
        for (var j = 0; j < dots.length; j++) {
          dots[j].classList.toggle('is-active', j === currentIndex);
        }
      }
    }

    function goTo(idx) {
      var maxIdx = getMaxIndex();
      if (idx > maxIdx) {
        currentIndex = 0;
      } else if (idx < 0) {
        currentIndex = maxIdx;
      } else {
        currentIndex = idx;
      }
      updatePosition();
    }

    function startAutoplay() {
      if (!autoplayEnabled || getMaxIndex() <= 0) return;
      stopAutoplay();
      autoplayTimer = setInterval(function () {
        var maxIdx = getMaxIndex();
        if (currentIndex >= maxIdx) {
          goTo(0);
        } else {
          goTo(currentIndex + 1);
        }
      }, autoplaySpeed);
    }

    function stopAutoplay() {
      if (autoplayTimer) {
        clearInterval(autoplayTimer);
        autoplayTimer = null;
      }
    }

    function restartAutoplay() {
      stopAutoplay();
      startAutoplay();
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goTo(currentIndex - 1);
        restartAutoplay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goTo(currentIndex + 1);
        restartAutoplay();
      });
    }

    // Touch swipe support (RTL-aware)
    var touchStartX = 0;
    var touchStartY = 0;
    viewport.addEventListener(
      'touchstart',
      function (e) {
        if (!e.touches || !e.touches[0]) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        stopAutoplay();
      },
      { passive: true }
    );
    viewport.addEventListener(
      'touchend',
      function (e) {
        if (!e.changedTouches || !e.changedTouches[0]) return;
        var dx = e.changedTouches[0].clientX - touchStartX;
        var dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
          var isRtl = window.getComputedStyle(track).direction === 'rtl';
          if (isRtl) {
            goTo(dx > 0 ? currentIndex + 1 : currentIndex - 1);
          } else {
            goTo(dx < 0 ? currentIndex + 1 : currentIndex - 1);
          }
        }
        startAutoplay();
      },
      { passive: true }
    );

    slider.addEventListener('mouseenter', stopAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);

    if (typeof ResizeObserver !== 'undefined') {
      var ro = new ResizeObserver(function () {
        rebuildDots();
        updatePosition();
      });
      ro.observe(viewport);
    } else {
      window.addEventListener('resize', function () {
        rebuildDots();
        updatePosition();
      });
    }

    rebuildDots();
    updatePosition();
    startAutoplay();
  }

  function initAllCarousels(scope) {
    var root = scope && scope.querySelectorAll ? scope : document;
    var sliders = root.querySelectorAll('.ff-slider[data-ff-slider]');
    for (var i = 0; i < sliders.length; i++) {
      initCarousel(sliders[i]);
    }
  }

  // 11. Interactive Stories Player (Digital Storefront & Clinical Pharmacy)
  var storyModalEl = null;
  var activeStoryStorageKey =
    'ff_seen_stories_' + (typeof ffAtelierData !== 'undefined' && ffAtelierData.activeDemo ? ffAtelierData.activeDemo : 'digital');
  var storyState = {
    stories: [],
    activeCard: null,
    index: 0,
    paused: false,
    progress: 0,
    timer: null,
    seenMap: {},
  };

  try {
    var savedSeen = localStorage.getItem(activeStoryStorageKey);
    if (savedSeen) storyState.seenMap = JSON.parse(savedSeen) || {};
  } catch (e) {}

  function saveSeenStory(key) {
    if (!key) return;
    storyState.seenMap[key] = 1;
    try {
      localStorage.setItem(activeStoryStorageKey, JSON.stringify(storyState.seenMap));
    } catch (e) {}
  }

  function syncStoryRings(card) {
    if (!card) return;
    var triggers = card.querySelectorAll('.ff-story-trigger');
    for (var i = 0; i < triggers.length; i++) {
      var idx = triggers[i].getAttribute('data-story-open');
      var ring = triggers[i].querySelector('.ff-story-ring');
      if (ring) {
        var key = card.id + '_' + idx;
        ring.classList.toggle('is-viewed', !!storyState.seenMap[key]);
      }
    }
  }

  function ensureStoryModal() {
    if (storyModalEl) return storyModalEl;
    var wrap = document.createElement('div');
    wrap.className = 'ff-story-modal';
    wrap.hidden = true;
    wrap.setAttribute('role', 'dialog');
    wrap.setAttribute('aria-modal', 'true');
    wrap.innerHTML =
      '<div class="ff-story-dialog">' +
      '  <img class="ff-story-stage-img" src="" alt="">' +
      '  <div class="ff-story-scrim-top"></div>' +
      '  <div class="ff-story-scrim-bottom"></div>' +
      '  <div class="ff-story-chrome-top">' +
      '    <div class="ff-story-progress"></div>' +
      '    <div class="ff-story-topbar">' +
      '      <div class="ff-story-author">' +
      '        <img class="ff-story-thumb" src="" alt="">' +
      '        <div>' +
      '          <strong class="ff-story-author-title"></strong>' +
      '          <span class="ff-story-author-meta"></span>' +
      '        </div>' +
      '      </div>' +
      '      <div class="ff-story-top-actions">' +
      '        <button type="button" class="ff-story-ctrl-btn" data-story-pause aria-label="توقف یا پخش"></button>' +
      '        <button type="button" class="ff-story-ctrl-btn" data-story-close aria-label="بستن">&times;</button>' +
      '      </div>' +
      '    </div>' +
      '  </div>' +
      '  <button type="button" class="ff-story-nav-btn ff-story-prev-btn" data-story-prev aria-label="قبلی">&#8250;</button>' +
      '  <button type="button" class="ff-story-nav-btn ff-story-next-btn" data-story-next aria-label="بعدی">&#8249;</button>' +
      '  <div class="ff-story-footer">' +
      '    <p class="ff-story-metric"></p>' +
      '    <h3 class="ff-story-heading"></h3>' +
      '    <p class="ff-story-caption"></p>' +
      '    <a class="ff-story-cta" href="#">مشاهده جزئیات ←</a>' +
      '  </div>' +
      '</div>';

    document.body.appendChild(wrap);
    storyModalEl = wrap;

    wrap.addEventListener('click', function (e) {
      if (e.target === wrap || e.target.closest('[data-story-close]')) {
        closeStoryModal();
        return;
      }
      if (e.target.closest('[data-story-pause]')) {
        storyState.paused = !storyState.paused;
        renderStoryPauseBtn();
        return;
      }
      if (e.target.closest('[data-story-prev]')) {
        stepStory(-1);
        return;
      }
      if (e.target.closest('[data-story-next]')) {
        stepStory(1);
        return;
      }
    });

    document.addEventListener('keydown', function (e) {
      if (!storyModalEl || storyModalEl.hidden) return;
      if (e.key === 'Escape') closeStoryModal();
      if (e.key === 'ArrowLeft') stepStory(1);
      if (e.key === 'ArrowRight') stepStory(-1);
      if (e.key === ' ') {
        e.preventDefault();
        storyState.paused = !storyState.paused;
        renderStoryPauseBtn();
      }
    });

    return storyModalEl;
  }

  function renderStoryPauseBtn() {
    if (!storyModalEl) return;
    var btn = storyModalEl.querySelector('[data-story-pause]');
    if (!btn) return;
    btn.innerHTML = storyState.paused ? '&#9654;' : '&#10074;&#10074;';
  }

  function renderActiveStory() {
    var item = storyState.stories[storyState.index];
    if (!item || !storyModalEl) return;

    if (storyState.activeCard) {
      saveSeenStory(storyState.activeCard.id + '_' + storyState.index);
      syncStoryRings(storyState.activeCard);
    }

    storyModalEl.querySelector('.ff-story-stage-img').src = item.img || '';
    storyModalEl.querySelector('.ff-story-stage-img').alt = item.title || '';
    storyModalEl.querySelector('.ff-story-thumb').src = item.img || '';
    storyModalEl.querySelector('.ff-story-author-title').textContent = item.shortLabel || '';
    storyModalEl.querySelector('.ff-story-author-meta').textContent = (item.category || '') + (item.duration ? ' · ' + item.duration : '');
    storyModalEl.querySelector('.ff-story-metric').textContent = item.metric || '';
    storyModalEl.querySelector('.ff-story-heading').textContent = item.title || '';
    storyModalEl.querySelector('.ff-story-caption').textContent = item.caption || '';
    var ctaEl = storyModalEl.querySelector('.ff-story-cta');
    ctaEl.textContent = (item.ctaText || 'مشاهده جزئیات') + ' ←';
    ctaEl.href = item.ctaUrl || '#';

    var progWrap = storyModalEl.querySelector('.ff-story-progress');
    progWrap.innerHTML = '';
    for (var i = 0; i < storyState.stories.length; i++) {
      var seg = document.createElement('div');
      seg.className = 'ff-story-seg';
      var fill = document.createElement('div');
      fill.className = 'ff-story-seg-fill';
      fill.style.width = i < storyState.index ? '100%' : i === storyState.index ? storyState.progress + '%' : '0%';
      seg.appendChild(fill);
      progWrap.appendChild(seg);
    }

    var prevBtn = storyModalEl.querySelector('[data-story-prev]');
    var nextBtn = storyModalEl.querySelector('[data-story-next]');
    if (prevBtn) prevBtn.disabled = storyState.index <= 0;
    if (nextBtn) nextBtn.disabled = storyState.index >= storyState.stories.length - 1;
    renderStoryPauseBtn();
  }

  function stepStory(delta) {
    var nextIdx = storyState.index + delta;
    if (nextIdx >= storyState.stories.length || nextIdx < 0) {
      if (delta > 0) closeStoryModal();
      return;
    }
    storyState.index = nextIdx;
    storyState.progress = 0;
    renderActiveStory();
  }

  function startStoryTimer() {
    if (storyState.timer) clearInterval(storyState.timer);
    storyState.timer = setInterval(function () {
      if (!storyModalEl || storyModalEl.hidden || storyState.paused) return;
      storyState.progress += 100 / 110; // ~5.5s at 50ms tick
      var fills = storyModalEl.querySelectorAll('.ff-story-seg-fill');
      if (fills[storyState.index]) {
        fills[storyState.index].style.width = Math.min(100, storyState.progress) + '%';
      }
      if (storyState.progress >= 100) {
        stepStory(1);
      }
    }, 50);
  }

  function openStoryModal(card, startIdx) {
    try {
      var data = JSON.parse(card.getAttribute('data-ff-stories') || '[]');
      if (!data.length) return;
      storyState.stories = data;
      storyState.activeCard = card;
      storyState.index = Math.max(0, Math.min(startIdx || 0, data.length - 1));
      storyState.paused = false;
      storyState.progress = 0;
      var m = ensureStoryModal();
      m.hidden = false;
      document.body.style.overflow = 'hidden';
      renderActiveStory();
      startStoryTimer();
    } catch (e) {}
  }

  function closeStoryModal() {
    if (storyModalEl) storyModalEl.hidden = true;
    document.body.style.overflow = '';
    if (storyState.timer) {
      clearInterval(storyState.timer);
      storyState.timer = null;
    }
  }

  function initTechStories(scope) {
    var root = scope && scope.querySelectorAll ? scope : document;
    var cards = root.querySelectorAll('.ff-stories-card[data-ff-stories]');
    for (var i = 0; i < cards.length; i++) {
      (function (card) {
        if (card.dataset.ffStoriesInit === '1') return;
        card.dataset.ffStoriesInit = '1';
        syncStoryRings(card);
        card.addEventListener('click', function (e) {
          var btn = e.target.closest('[data-story-open]');
          if (!btn) return;
          var idx = parseInt(btn.getAttribute('data-story-open') || '0', 10) || 0;
          openStoryModal(card, idx);
        });
      })(cards[i]);
    }
  }

  // 12. Modern Pharmacy Hero Campaign Slider (.ff-phm-hero-slider)
  function initPharmacyHeroSliders(scope) {
    var root = scope && scope.querySelectorAll ? scope : document;
    var sliders = root.querySelectorAll('.ff-phm-hero-slider[data-ff-phm-hero]');
    for (var i = 0; i < sliders.length; i++) {
      (function (box) {
        if (box.dataset.ffPhmHeroInit === '1') return;
        box.dataset.ffPhmHeroInit = '1';

        var slides = Array.prototype.slice.call(box.querySelectorAll('.ff-phm-hero-slide'));
        var dots = Array.prototype.slice.call(box.querySelectorAll('.ff-phm-hero-dot'));
        var prevBtn = box.querySelector('[data-phm-prev]');
        var nextBtn = box.querySelector('[data-phm-next]');
        if (slides.length <= 1) return;

        var current = 0;
        var autoplay = box.getAttribute('data-autoplay') === 'yes';
        var speed = parseInt(box.getAttribute('data-speed') || '6000', 10) || 6000;
        var timer = null;

        function setSlide(idx) {
          current = (idx + slides.length) % slides.length;
          for (var s = 0; s < slides.length; s++) {
            slides[s].classList.toggle('is-active', s === current);
          }
          for (var d = 0; d < dots.length; d++) {
            dots[d].classList.toggle('is-active', d === current);
          }
        }

        function startTimer() {
          if (!autoplay) return;
          stopTimer();
          timer = setInterval(function () {
            setSlide(current + 1);
          }, speed);
        }

        function stopTimer() {
          if (timer) {
            clearInterval(timer);
            timer = null;
          }
        }

        if (prevBtn) {
          prevBtn.addEventListener('click', function () {
            setSlide(current - 1);
            startTimer();
          });
        }
        if (nextBtn) {
          nextBtn.addEventListener('click', function () {
            setSlide(current + 1);
            startTimer();
          });
        }
        for (var j = 0; j < dots.length; j++) {
          (function (dIdx) {
            dots[dIdx].addEventListener('click', function () {
              setSlide(dIdx);
              startTimer();
            });
          })(j);
        }

        box.addEventListener('mouseenter', stopTimer);
        box.addEventListener('mouseleave', startTimer);
        startTimer();
      })(sliders[i]);
    }
  }

  // 13. Modern Pharmacy Flash Deals Live Countdown Timer (.ff-phm-countdown)
  function toFaDigits(numStr) {
    var map = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    return String(numStr).replace(/\d/g, function (d) {
      return map[parseInt(d, 10)] || d;
    });
  }

  function initPharmacyCountdowns(scope) {
    var root = scope && scope.querySelectorAll ? scope : document;
    var timers = root.querySelectorAll('.ff-phm-countdown[data-ff-countdown]');
    for (var i = 0; i < timers.length; i++) {
      (function (el) {
        if (el.dataset.ffCountdownInit === '1') return;
        el.dataset.ffCountdownInit = '1';

        var total = parseInt(el.getAttribute('data-ff-countdown') || '20539', 10) || 20539;
        var hEl = el.querySelector('[data-cd-hours]');
        var mEl = el.querySelector('[data-cd-mins]');
        var sEl = el.querySelector('[data-cd-secs]');

        function renderClock() {
          var hrs = Math.floor(total / 3600);
          var mins = Math.floor((total % 3600) / 60);
          var secs = total % 60;
          if (hEl) hEl.textContent = toFaDigits((hrs < 10 ? '0' : '') + hrs);
          if (mEl) mEl.textContent = toFaDigits((mins < 10 ? '0' : '') + mins);
          if (sEl) sEl.textContent = toFaDigits((secs < 10 ? '0' : '') + secs);
        }

        renderClock();
        setInterval(function () {
          total = total > 1 ? total - 1 : 6 * 3600;
          renderClock();
        }, 1000);
      })(timers[i]);
    }
  }

  initAllCarousels(document);
  initTechStories(document);
  initPharmacyHeroSliders(document);
  initPharmacyCountdowns(document);

  // Re-initialize inside Elementor Editor Preview & Live Widget Changes
  if (typeof window.jQuery !== 'undefined') {
    window.jQuery(window).on('elementor/frontend/init', function () {
      if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
          initAllCarousels($scope[0]);
          initTechStories($scope[0]);
          initPharmacyHeroSliders($scope[0]);
          initPharmacyCountdowns($scope[0]);
        });
      }
    });
  }
})();


