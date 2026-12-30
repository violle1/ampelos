/**
 * Ampelos Core JS - Interattività, Dialogs, Paywall & User Area
 */

const AmpelosUI = (() => {
  'use strict';

  // Config fallback if not localized by WP
  const settings = window.AmpelosSettings || {
    ajaxUrl: '/wp-admin/admin-ajax.php',
    nonce: '',
    isLoggedIn: false,
    isSubscribed: false,
    strings: {
      saved: 'Salvato nei tuoi articoli',
      removed: 'Rimosso dai tuoi articoli',
      loginRequired: 'È necessario accedere per salvare l\'articolo.'
    }
  };

  function init() {
    initModals();
    initReadingProgress();
    initMobileNav();
    initTabs();
    initAjaxForms();
    initContactForms();
    initDashboardAndNewsletterForms();
    initElementorTriggers();
    initSearchFilter();
    initBackToTop();
  }

  // Gestione reale Newsletter Footer + Preferenze, Profilo e Rinnovo Area Personale
  function initDashboardAndNewsletterForms() {
    const showBox = (box, ok, text) => {
      if (!box) return;
      box.style.display = 'block';
      if (ok) {
        box.style.background = '#eaf3ed';
        box.style.color = '#174826';
        box.style.borderColor = '#c2decb';
      } else {
        box.style.background = '#fdf2f2';
        box.style.color = '#991b1b';
        box.style.borderColor = '#f5c2c7';
      }
      box.textContent = text;
    };

    // 1. Newsletter Footer
    document.querySelectorAll('.ampelos-form-newsletter').forEach(form => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const fb  = form.querySelector('.ampelos-newsletter-feedback');
        const orig = btn ? btn.textContent : 'Iscriviti';
        if (btn) { btn.disabled = true; btn.textContent = '...'; }

        const fd = new FormData(form);
        fd.append('action', 'ampelos_newsletter_subscribe');
        fd.append('security', settings.nonce);

        fetch(settings.ajaxUrl, { method: 'POST', body: fd })
          .then(r => r.json())
          .then(data => {
            if (btn) { btn.disabled = false; btn.textContent = orig; }
            if (fb) {
              fb.style.display = 'block';
              if (data.success) {
                fb.style.background = 'rgba(74, 222, 128, 0.14)';
                fb.style.color = '#bbf7d0';
                fb.textContent = data.data.message;
                form.reset();
              } else {
                fb.style.background = 'rgba(248, 113, 113, 0.16)';
                fb.style.color = '#fecaca';
                fb.textContent = (data.data && data.data.message) || 'Errore durante l\'iscrizione.';
              }
            }
          })
          .catch(() => {
            if (btn) { btn.disabled = false; btn.textContent = orig; }
          });
      });
    });

    // 2. Preferenze Newsletter Area Personale
    const nlForm = document.getElementById('ampelos-form-newsletter-prefs');
    if (nlForm) {
      nlForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = nlForm.querySelector('button[type="submit"]');
        const fb  = document.getElementById('ampelos-nl-prefs-feedback');
        const orig = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Salvataggio...'; }

        const fd = new FormData(nlForm);
        fd.append('action', 'ampelos_save_newsletter_prefs');
        fd.append('security', settings.nonce);

        fetch(settings.ajaxUrl, { method: 'POST', body: fd })
          .then(r => r.json())
          .then(data => {
            if (btn) { btn.disabled = false; btn.textContent = orig; }
            showBox(fb, !!data.success, (data.data && data.data.message) || 'Operazione completata.');
          })
          .catch(() => {
            if (btn) { btn.disabled = false; btn.textContent = orig; }
            showBox(fb, false, 'Errore di rete durante il salvataggio.');
          });
      });
    }

    // 3. Aggiornamento Profilo & Password Area Personale
    const profForm = document.getElementById('ampelos-form-profile');
    if (profForm) {
      profForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = profForm.querySelector('button[type="submit"]');
        const fb  = document.getElementById('ampelos-profile-feedback');
        const orig = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Salvataggio...'; }

        const fd = new FormData(profForm);
        fd.append('action', 'ampelos_update_profile');
        fd.append('security', settings.nonce);

        fetch(settings.ajaxUrl, { method: 'POST', body: fd })
          .then(r => r.json())
          .then(data => {
            if (btn) { btn.disabled = false; btn.textContent = orig; }
            showBox(fb, !!data.success, (data.data && data.data.message) || 'Profilo aggiornato.');
            if (data.success) {
              const passInput = document.getElementById('ampelos-profile-pass');
              if (passInput) passInput.value = '';
            }
          })
          .catch(() => {
            if (btn) { btn.disabled = false; btn.textContent = orig; }
            showBox(fb, false, 'Errore di rete durante l\'aggiornamento del profilo.');
          });
      });
    }

    // 4. Toggle Rinnovo Automatico Abbonamento
    const renewBtn = document.getElementById('ampelos-btn-toggle-renew');
    if (renewBtn) {
      renewBtn.addEventListener('click', () => {
        const isActive = renewBtn.getAttribute('data-active') === '1';
        const promptMsg = isActive
          ? 'Vuoi davvero disattivare il rinnovo automatico? Manterrai l\'accesso fino alla scadenza del periodo attivo.'
          : 'Vuoi riattivare il rinnovo automatico del tuo abbonamento?';
        if (!confirm(promptMsg)) return;

        const fb = document.getElementById('ampelos-renew-feedback');
        renewBtn.disabled = true;

        const fd = new FormData();
        fd.append('action', 'ampelos_toggle_auto_renew');
        fd.append('security', settings.nonce);

        fetch(settings.ajaxUrl, { method: 'POST', body: fd })
          .then(r => r.json())
          .then(data => {
            renewBtn.disabled = false;
            if (data.success) {
              const nowActive = data.data.status === 'active';
              renewBtn.setAttribute('data-active', nowActive ? '1' : '0');
              renewBtn.textContent = nowActive ? 'Disattiva rinnovo automatico' : 'Riattiva rinnovo automatico';
              renewBtn.style.color = nowActive ? '#9d3a3a' : '';
              renewBtn.style.borderColor = nowActive ? '#d8aaaa' : '';

              const badge = document.getElementById('ampelos-renew-badge');
              if (badge) {
                badge.style.background = nowActive ? '#e2f0e6' : '#fef3c7';
                badge.style.color = nowActive ? '#1e6939' : '#92400e';
                const dot = badge.querySelector('span:first-child');
                if (dot) dot.style.background = nowActive ? '#22c55e' : '#f59e0b';
                const txt = badge.querySelector('.ampelos-renew-badge-text');
                if (txt) txt.textContent = nowActive ? 'Attivo & Rinnovabile' : 'Attivo • Rinnovo disattivato';
              }
              showBox(fb, true, data.data.message);
            } else {
              showBox(fb, false, (data.data && data.data.message) || 'Errore durante l\'aggiornamento.');
            }
          })
          .catch(() => {
            renewBtn.disabled = false;
            showBox(fb, false, 'Errore di rete.');
          });
      });
    }

    // 5. Apertura Portale Clienti Stripe (Fatture, Carta, Disdetta)
    const portalBtn = document.getElementById('ampelos-btn-stripe-portal');
    if (portalBtn) {
      portalBtn.addEventListener('click', () => {
        const fb = document.getElementById('ampelos-renew-feedback');
        const orig = portalBtn.textContent;
        portalBtn.disabled = true;
        portalBtn.textContent = 'Apertura Portale Stripe...';

        const fd = new FormData();
        fd.append('action', 'ampelos_stripe_portal');
        fd.append('security', settings.nonce);

        fetch(settings.ajaxUrl, { method: 'POST', body: fd })
          .then(r => r.json())
          .then(data => {
            if (data.success && data.data && data.data.url) {
              window.location.href = data.data.url;
            } else {
              portalBtn.disabled = false;
              portalBtn.textContent = orig;
              showBox(fb, false, (data.data && data.data.message) || 'Impossibile aprire il portale Stripe.');
            }
          })
          .catch(() => {
            portalBtn.disabled = false;
            portalBtn.textContent = orig;
            showBox(fb, false, 'Errore di connessione con Stripe.');
          });
      });
    }
  }

  // Trigger nativi per pulsanti Elementor Free (#ampelos-login, #ampelos-register, #ampelos-search, #ampelos-plan-*)
  function initElementorTriggers() {
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href^="#ampelos-"], .ampelos-trigger-login, .ampelos-trigger-register, .ampelos-trigger-search');
      if (!link) return;

      const href = link.getAttribute('href') || '';

      if (href === '#ampelos-login' || link.classList.contains('ampelos-trigger-login')) {
        e.preventDefault();
        openModal('modal-login');
      } else if (href === '#ampelos-register' || link.classList.contains('ampelos-trigger-register')) {
        e.preventDefault();
        openModal('modal-register');
      } else if (href === '#ampelos-search' || link.classList.contains('ampelos-trigger-search')) {
        e.preventDefault();
        openModal('modal-search');
      } else if (href === '#ampelos-plan-mensile') {
        e.preventDefault();
        openRegisterPlan('mensile');
      } else if (href === '#ampelos-plan-annuale') {
        e.preventDefault();
        openRegisterPlan('annuale');
      } else if (href === '#ampelos-plan-sostenitore') {
        e.preventDefault();
        openRegisterPlan('sostenitore');
      }
    });
  }

  // Invio reale Form Contatti (usato sia da page-contatti.php che dallo shortcode [ampelos_form_contatti])
  function initContactForms() {
    const forms = document.querySelectorAll('.ampelos-ajax-contact-form');
    if (!forms.length) return;

    forms.forEach(form => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const feedback = form.parentElement.querySelector('.ampelos-contact-feedback');
        const originalHtml = btn ? btn.innerHTML : '';

        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span>Invio in corso...</span>';
        }

        const formData = new FormData(form);
        formData.append('action', 'ampelos_ajax_contact');
        formData.append('security', settings.nonce);

        fetch(settings.ajaxUrl, {
          method: 'POST',
          body: formData
        })
        .then(r => r.json())
        .then(data => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = data.success ? '<span>Messaggio Inviato ✓</span>' : originalHtml;
          }
          if (feedback) {
            feedback.style.display = 'block';
            if (data.success) {
              feedback.style.background = '#eaf3ed';
              feedback.style.color = '#174826';
              feedback.style.borderColor = '#c2decb';
              feedback.innerHTML = data.data.message;
              form.reset();
              setTimeout(() => {
                if (btn) btn.innerHTML = originalHtml;
              }, 3500);
            } else {
              feedback.style.background = '#fdf2f2';
              feedback.style.color = '#991b1b';
              feedback.style.borderColor = '#f5c2c7';
              feedback.innerHTML = data.data && data.data.message ? data.data.message : 'Si è verificato un errore durante l\'invio. Riprova tra poco.';
            }
          }
        })
        .catch(() => {
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
          }
          if (feedback) {
            feedback.style.display = 'block';
            feedback.style.background = '#fdf2f2';
            feedback.style.color = '#991b1b';
            feedback.style.borderColor = '#f5c2c7';
            feedback.innerHTML = 'Errore di connessione. Puoi scriverci direttamente a <strong>redazione@ampelos.it</strong>.';
          }
        });
      });
    });
  }

  function initBackToTop() {
    const btn = document.getElementById('ampelos-back-to-top');
    if (!btn) return;
    window.addEventListener('scroll', () => {
      if (window.scrollY > 300) {
        btn.classList.add('visible');
      } else {
        btn.classList.remove('visible');
      }
    }, { passive: true });

    btn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // Modern HTML <dialog> Management with light dismiss
  function initModals() {
    const dialogs = document.querySelectorAll('dialog.ampelos-modal');

    dialogs.forEach(dialog => {
      // Light-dismiss: click outside the modal bounding rect
      dialog.addEventListener('click', (e) => {
        const rect = dialog.getBoundingClientRect();
        const isInDialog = (
          rect.top <= e.clientY &&
          e.clientY <= rect.top + rect.height &&
          rect.left <= e.clientX &&
          e.clientX <= rect.left + rect.width
        );
        if (!isInDialog) {
          dialog.close();
        }
      });

      // Close buttons inside dialog
      const closeBtns = dialog.querySelectorAll('.ampelos-modal-close, [data-action="close-modal"]');
      closeBtns.forEach(btn => {
        btn.addEventListener('click', () => dialog.close());
      });
    });
  }

  function openModal(modalId) {
    const dialog = document.getElementById(modalId);
    if (dialog && typeof dialog.showModal === 'function') {
      dialog.showModal();
    }
  }

  function closeModal(modalId) {
    const dialog = document.getElementById(modalId);
    if (dialog && typeof dialog.close === 'function') {
      dialog.close();
    }
  }

  function openRegisterPlan(planName) {
    // Se l'utente è già loggato e Stripe è attivo, avvia subito Stripe Checkout
    if (settings.isLoggedIn && settings.stripeEnabled) {
      const fd = new FormData();
      fd.append('action', 'ampelos_stripe_checkout');
      fd.append('security', settings.nonce);
      fd.append('plan', planName || 'annuale');

      fetch(settings.ajaxUrl, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          if (data.success && data.data && data.data.url) {
            window.location.href = data.data.url;
          } else {
            alert((data.data && data.data.message) || 'Impossibile avviare il pagamento Stripe.');
          }
        })
        .catch(() => alert('Errore di connessione con il server pagamenti.'));
      return;
    }

    const planSelect = document.getElementById('ampelos-register-plan');
    if (planSelect) {
      planSelect.value = planName;
    }
    openModal('modal-register');
  }

  // Reading Progress Bar for editorial articles
  function initReadingProgress() {
    const progressBar = document.getElementById('ampelos-reading-progress');
    const articleBody = document.querySelector('.ampelos-article-body');

    if (!progressBar || !articleBody) return;

    window.addEventListener('scroll', () => {
      const rect = articleBody.getBoundingClientRect();
      const totalHeight = rect.height;
      const windowHeight = window.innerHeight;
      const scrolled = windowHeight - rect.top;

      let percentage = (scrolled / totalHeight) * 100;
      percentage = Math.max(0, Math.min(100, percentage));

      progressBar.style.width = percentage + '%';
    }, { passive: true });
  }

  // Mobile Navigation Drawer Toggle
  function initMobileNav() {
    const toggleBtn = document.getElementById('ampelos-mobile-toggle');
    if (!toggleBtn) return;

    toggleBtn.addEventListener('click', () => {
      document.body.classList.toggle('ampelos-mobile-menu-open');
    });

    // Submenu click toggles on touch/mobile
    const dropdownToggles = document.querySelectorAll('.ampelos-menu-primary > li.has-dropdown > a');
    dropdownToggles.forEach(link => {
      link.addEventListener('click', (e) => {
        if (window.innerWidth <= 991) {
          e.preventDefault();
          const dropdown = link.parentElement.querySelector('.ampelos-dropdown');
          if (dropdown) {
            dropdown.classList.toggle('open');
          }
        }
      });
    });
  }

  // Dashboard Tabs in Area Personale
  function initTabs() {
    const tabs = document.querySelectorAll('.ampelos-dash-tab');
    if (!tabs.length) return;

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        const targetId = tab.getAttribute('data-tab');

        // Deactivate all
        tabs.forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.ampelos-dash-panel').forEach(p => p.classList.remove('active'));

        // Activate selected
        tab.classList.add('active');
        const targetPanel = document.getElementById('panel-' + targetId);
        if (targetPanel) {
          targetPanel.classList.add('active');
        }
      });
    });
  }

  // Toggle Save Article
  function toggleSaveArticle(postId, buttonElem) {
    if (!settings.isLoggedIn) {
      alert(settings.strings.loginRequired);
      openModal('modal-login');
      return;
    }

    const formData = new FormData();
    formData.append('action', 'ampelos_toggle_save_article');
    formData.append('security', settings.nonce);
    formData.append('post_id', postId);

    fetch(settings.ajaxUrl, {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        if (buttonElem) {
          buttonElem.classList.toggle('is-saved', data.data.action === 'saved');
          const label = buttonElem.querySelector('.ampelos-save-label');
          if (label) {
            label.textContent = data.data.action === 'saved' ? 'Salvato' : 'Salva articolo';
          }
        }
      }
    })
    .catch(err => console.error('Error saving article:', err));
  }

  // AJAX Login & Register forms
  function initAjaxForms() {
    // Login form
    const loginForm = document.getElementById('ampelos-form-login');
    if (loginForm) {
      loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        const msgBox = loginForm.querySelector('.ampelos-form-message');
        if (submitBtn) submitBtn.disabled = true;

        const formData = new FormData(loginForm);
        formData.append('action', 'ampelos_ajax_login');
        formData.append('security', settings.nonce);

        fetch(settings.ajaxUrl, {
          method: 'POST',
          body: formData
        })
        .then(r => r.json())
        .then(data => {
          if (submitBtn) submitBtn.disabled = false;
          if (data.success) {
            if (msgBox) {
              msgBox.className = 'ampelos-form-message success';
              msgBox.textContent = data.data.message;
            }
            setTimeout(() => {
              window.location.href = data.data.redirect || window.location.href;
            }, 800);
          } else {
            if (msgBox) {
              msgBox.className = 'ampelos-form-message error';
              msgBox.textContent = data.data.message;
            }
          }
        })
        .catch(err => {
          if (submitBtn) submitBtn.disabled = false;
          console.error(err);
        });
      });
    }

    // Register form
    const regForm = document.getElementById('ampelos-form-register');
    if (regForm) {
      regForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const submitBtn = regForm.querySelector('button[type="submit"]');
        const msgBox = regForm.querySelector('.ampelos-form-message');
        if (submitBtn) submitBtn.disabled = true;

        const formData = new FormData(regForm);
        formData.append('action', 'ampelos_ajax_register');
        formData.append('security', settings.nonce);

        fetch(settings.ajaxUrl, {
          method: 'POST',
          body: formData
        })
        .then(r => r.json())
        .then(data => {
          if (submitBtn) submitBtn.disabled = false;
          if (data.success) {
            if (msgBox) {
              msgBox.className = 'ampelos-form-message success';
              msgBox.textContent = data.data.message;
            }
            setTimeout(() => {
              window.location.href = data.data.redirect || window.location.href;
            }, 1000);
          } else {
            if (msgBox) {
              msgBox.className = 'ampelos-form-message error';
              msgBox.textContent = data.data.message;
            }
          }
        })
        .catch(err => {
          if (submitBtn) submitBtn.disabled = false;
          console.error(err);
        });
      });
    }
  }

  // Instant Search in Modal
  function initSearchFilter() {
    const searchInput = document.getElementById('ampelos-search-input');
    const searchResults = document.getElementById('ampelos-search-results');
    if (!searchInput || !searchResults) return;

    let timeout;
    searchInput.addEventListener('input', (e) => {
      clearTimeout(timeout);
      const query = e.target.value.trim().toLowerCase();
      if (query.length < 2) {
        searchResults.innerHTML = '<p class="ampelos-search-placeholder">Digita almeno 2 caratteri per cercare saggi, territori, autori o rubriche...</p>';
        return;
      }

      timeout = setTimeout(() => {
        searchResults.innerHTML = '<p class="ampelos-search-loading">Ricerca in corso nell\'archivio Ampelos...</p>';
        // Client-side quick filter or WP REST API endpoint
        fetch(`${settings.homeUrl}wp-json/wp/v2/posts?search=${encodeURIComponent(query)}&_embed`)
          .then(r => {
            if (!r.ok) throw new Error('Network error');
            return r.json();
          })
          .then(posts => {
            if (!posts.length) {
              searchResults.innerHTML = `<p class="ampelos-search-empty">Nessun articolo trovato per "${query}".</p>`;
              return;
            }
            let html = '<div class="ampelos-search-list">';
            posts.forEach(p => {
              html += `
                <a href="${p.link}" class="ampelos-search-item">
                  <h4>${p.title.rendered}</h4>
                  <p>${p.excerpt ? p.excerpt.rendered.replace(/<[^>]+>/g, '').substring(0, 100) + '...' : ''}</p>
                </a>
              `;
            });
            html += '</div>';
            searchResults.innerHTML = html;
          })
          .catch(() => {
            // Local fallback simulation if REST API not responding
            searchResults.innerHTML = `<p class="ampelos-search-info">Premi Invio per visualizzare tutti i risultati per "<strong>${query}</strong>"</p>`;
          });
      }, 300);
    });
  }

  function toggleMobileDrawer(open) {
    const overlay = document.getElementById('ampelos-drawer-overlay');
    const drawer = document.getElementById('ampelos-mobile-drawer');
    if (!overlay || !drawer) return;
    if (open) {
      overlay.classList.add('active');
      drawer.classList.add('active');
      document.body.style.overflow = 'hidden';
    } else {
      overlay.classList.remove('active');
      drawer.classList.remove('active');
      document.body.style.overflow = '';
    }
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      toggleMobileDrawer(false);
    }
  });

  // Public API
  return {
    init,
    openModal,
    closeModal,
    openRegisterPlan,
    toggleSaveArticle,
    toggleMobileDrawer
  };
})();

document.addEventListener('DOMContentLoaded', AmpelosUI.init);

