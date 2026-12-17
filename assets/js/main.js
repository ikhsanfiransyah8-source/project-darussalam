/**
 * Interaksi Frontend Pondok Pesantren Darussalam Rajapolah Tasikmalaya
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Sticky Navbar Elevation
  const header = document.getElementById('mainHeader');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 2. Mobile Navigation Toggle
  const navToggle = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      const open = navMenu.classList.toggle('open');
      navToggle.classList.toggle('active', open);
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    // Dropdown toggle on mobile
    navMenu.querySelectorAll('.has-dropdown > .nav-link').forEach((link) => {
      link.addEventListener('click', (e) => {
        if (window.innerWidth <= 992) {
          const parent = link.parentElement;
          if (!parent.classList.contains('open')) {
            e.preventDefault();
            navMenu.querySelectorAll('.has-dropdown.open').forEach((el) => {
              if (el !== parent) el.classList.remove('open');
            });
            parent.classList.add('open');
          }
        }
      });
    });

    // Tutup menu mobile otomatis saat tautan submenu atau tautan biasa diklik
    navMenu.querySelectorAll('a:not(.has-dropdown > .nav-link)').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 992) {
          navMenu.classList.remove('open');
          navToggle.classList.remove('active');
          navToggle.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  // 3. Lightbox Modal for Gallery
  const lightbox = document.getElementById('galleryLightbox');
  if (lightbox) {
    const lbImg = lightbox.querySelector('#lbImage');
    const lbTitle = lightbox.querySelector('#lbTitle');
    const lbDesc = lightbox.querySelector('#lbDesc');
    const lbCat = lightbox.querySelector('#lbCategory');
    const closeBtn = lightbox.querySelector('.lightbox-close');

    document.querySelectorAll('[data-lightbox]').forEach((card) => {
      card.addEventListener('click', () => {
        lbImg.src = card.dataset.src || '';
        lbImg.alt = card.dataset.title || '';
        lbTitle.textContent = card.dataset.title || '';
        lbDesc.textContent = card.dataset.desc || '';
        lbCat.textContent = card.dataset.category || '';
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
      });
    });

    const closeLightbox = () => {
      lightbox.classList.remove('open');
      document.body.style.overflow = '';
    };

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && lightbox.classList.contains('open')) {
        closeLightbox();
      }
    });
  }

  // 4. Scroll Reveal Subtle Entrance
  const revealItems = document.querySelectorAll('.reveal');
  if (revealItems.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealItems.forEach((el) => observer.observe(el));
  } else {
    revealItems.forEach((el) => el.classList.add('visible'));
  }

  // 5. Auto-dismiss flash alerts gently if close button clicked
  document.querySelectorAll('.alert-close').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.alert')?.remove();
    });
  });

  // 6. Reusable Horizontal Slider (Berita & Testimoni: Prev/Next + Drag + Swipe + Dots)
  const setupHorizontalSlider = (sliderId, prevId, nextId, dotsId, cardSelector, itemLabel) => {
    const slider = document.getElementById(sliderId);
    if (!slider) return;

    const prevBtn = document.getElementById(prevId);
    const nextBtn = document.getElementById(nextId);
    const dotsWrap = document.getElementById(dotsId);
    const cards = Array.from(slider.querySelectorAll(cardSelector));

    const getStep = () => {
      if (!cards.length) return 340;
      const style = window.getComputedStyle(slider);
      const gap = parseFloat(style.gap) || 24;
      return cards[0].getBoundingClientRect().width + gap;
    };

    const dots = [];
    if (dotsWrap && cards.length > 1) {
      cards.forEach((_, idx) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'slider-dot' + (idx === 0 ? ' active' : '');
        dot.setAttribute('aria-label', `${itemLabel} ${idx + 1}`);
        dot.addEventListener('click', () => {
          slider.scrollTo({ left: idx * getStep(), behavior: 'smooth' });
        });
        dotsWrap.appendChild(dot);
        dots.push(dot);
      });
    }

    const updateSliderUI = () => {
      const maxScroll = Math.max(0, slider.scrollWidth - slider.clientWidth);
      if (prevBtn) prevBtn.disabled = slider.scrollLeft <= 4;
      if (nextBtn) nextBtn.disabled = slider.scrollLeft >= maxScroll - 4;

      if (dots.length) {
        const step = getStep();
        let activeIdx = Math.round(slider.scrollLeft / step);
        if (slider.scrollLeft >= maxScroll - 8) activeIdx = dots.length - 1;
        activeIdx = Math.max(0, Math.min(dots.length - 1, activeIdx));
        dots.forEach((d, i) => d.classList.toggle('active', i === activeIdx));
      }
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        slider.scrollBy({ left: -getStep(), behavior: 'smooth' });
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        slider.scrollBy({ left: getStep(), behavior: 'smooth' });
      });
    }

    let isDown = false;
    let startX = 0;
    let startScrollLeft = 0;
    let moved = false;

    slider.addEventListener('mousedown', (e) => {
      if (e.button !== 0) return;
      isDown = true;
      moved = false;
      startX = e.pageX - slider.offsetLeft;
      startScrollLeft = slider.scrollLeft;
      slider.classList.add('is-dragging');
    });

    const stopDragging = () => {
      if (!isDown) return;
      isDown = false;
      slider.classList.remove('is-dragging');
    };

    window.addEventListener('mouseup', stopDragging);
    slider.addEventListener('mouseleave', stopDragging);

    slider.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      const x = e.pageX - slider.offsetLeft;
      const walk = (x - startX) * 1.25;
      if (Math.abs(walk) > 6) moved = true;
      slider.scrollLeft = startScrollLeft - walk;
    });

    slider.addEventListener('click', (e) => {
      if (moved) {
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }
    }, true);

    slider.addEventListener('scroll', updateSliderUI, { passive: true });
    window.addEventListener('resize', updateSliderUI);
    updateSliderUI();
  };

  setupHorizontalSlider('newsSlider', 'newsPrev', 'newsNext', 'newsDots', '.news-card', 'Berita');
  setupHorizontalSlider('testiSlider', 'testiPrev', 'testiNext', 'testiDots', '.testi-card', 'Testimoni');

  // 7. Fee Tabs (Rincian Biaya PSB per Jenjang)
  const feeTabs = document.querySelectorAll('[data-fee-tab]');
  if (feeTabs.length) {
    feeTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const target = tab.dataset.feeTab;
        feeTabs.forEach((t) => {
          const isAct = t === tab;
          t.classList.toggle('active', isAct);
          t.setAttribute('aria-selected', isAct ? 'true' : 'false');
        });
        document.querySelectorAll('[data-fee-panel]').forEach((panel) => {
          panel.classList.toggle('active', panel.dataset.feePanel === target);
        });
      });
    });
  }

  // 8. FAQ Accordion (Tanya Jawab PSB)
  const faqAccordion = document.getElementById('faqAccordion');
  if (faqAccordion) {
    faqAccordion.querySelectorAll('.faq-question').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const wasActive = item.classList.contains('active');
        faqAccordion.querySelectorAll('.faq-item').forEach((el) => {
          el.classList.remove('active');
          el.querySelector('.faq-question')?.setAttribute('aria-expanded', 'false');
        });
        if (!wasActive) {
          item.classList.add('active');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });
  }

  // 9. Video YouTube Lightbox Modal Player
  const videoModal = document.getElementById('videoLightbox');
  if (videoModal) {
    const stage = document.getElementById('videoPlayerStage');
    const vTitle = document.getElementById('vidModalTitle');
    const vDesc = document.getElementById('vidModalDesc');
    const vClose = document.getElementById('videoModalClose');

    const closeVideoModal = () => {
      videoModal.classList.remove('open');
      if (stage) stage.innerHTML = '';
      document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-video-trigger]').forEach((card) => {
      card.addEventListener('click', () => {
        const ytId = (card.dataset.youtubeId || '').trim();
        const ytUrl = (card.dataset.youtubeUrl || '').trim();
        const title = card.dataset.videoTitle || '';
        const desc = card.dataset.videoDesc || '';
        const poster = card.dataset.videoPoster || '';

        if (vTitle) vTitle.textContent = title;
        if (vDesc) vDesc.textContent = desc;

        if (stage) {
          if (ytId) {
            stage.innerHTML = `<iframe src="https://www.youtube.com/embed/${encodeURIComponent(ytId)}?autoplay=1&rel=0" title="${title.replace(/"/g, '&quot;')}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
          } else {
            stage.innerHTML = `
              <div class="video-external-fallback" style="background-image:url('${poster.replace(/'/g, '')}');">
                <i class="fa-brands fa-youtube" style="font-size:3.2rem;color:#ef4444;margin-bottom:12px;"></i>
                <h3 style="color:#fff;margin-bottom:8px;max-width:520px;">Tonton di Channel YouTube Darussalam</h3>
                <p style="color:rgba(255,255,255,.85);max-width:480px;font-size:.9rem;margin-bottom:18px;">
                  Klik tombol di bawah untuk membuka video di YouTube, atau tempel tautan video YouTube langsung di Panel Admin &rarr; Galeri Foto &amp; Video agar terputar otomatis di sini.
                </p>
                <a href="${ytUrl || 'https://www.youtube.com'}" target="_blank" rel="noopener" class="btn btn-gold">
                  <i class="fa-brands fa-youtube"></i> Buka di YouTube
                </a>
              </div>`;
          }
        }

        videoModal.classList.add('open');
        document.body.style.overflow = 'hidden';
      });
    });

    if (vClose) vClose.addEventListener('click', closeVideoModal);
    videoModal.addEventListener('click', (e) => {
      if (e.target === videoModal) closeVideoModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && videoModal.classList.contains('open')) {
        closeVideoModal();
      }
    });
  }
});
