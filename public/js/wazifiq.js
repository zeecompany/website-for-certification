/* ==========================================================================
   WAZIFIQ — Platform JavaScript (dependency-free)
   Developed by Zain Shami
   --------------------------------------------------------------------------
   Modules: theme, sidebar, dropdowns, toasts, modals, confirmations,
            table quick-filter, notification bell, exam timer,
            question builder, star inputs, file previews, copy buttons.
   ========================================================================== */

(function () {
  'use strict';

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  /* ---------------------------------------------------------------- theme */
  const THEME_KEY = 'wazifiq-theme';

  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    $$('[data-theme-toggle]').forEach((btn) => {
      btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
    });
  }

  function initTheme() {
    const saved = localStorage.getItem(THEME_KEY);
    const preferred = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    applyTheme(saved || preferred);

    $$('[data-theme-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, next);
        applyTheme(next);
      });
    });
  }

  /* -------------------------------------------------------------- sidebar */
  function initSidebar() {
    const layout = $('.app-layout');
    if (!layout) return;

    const KEY = 'wazifiq-sidebar-collapsed';
    if (localStorage.getItem(KEY) === '1' && window.innerWidth > 860) {
      layout.classList.add('sidebar-collapsed');
    }

    $$('[data-sidebar-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (window.innerWidth <= 860) {
          layout.classList.toggle('sidebar-open');
        } else {
          layout.classList.toggle('sidebar-collapsed');
          localStorage.setItem(KEY, layout.classList.contains('sidebar-collapsed') ? '1' : '0');
        }
      });
    });

    // Close the mobile drawer when clicking the backdrop.
    document.addEventListener('click', (e) => {
      if (window.innerWidth <= 860 && layout.classList.contains('sidebar-open')) {
        if (!e.target.closest('.sidebar') && !e.target.closest('[data-sidebar-toggle]')) {
          layout.classList.remove('sidebar-open');
        }
      }
    });
  }

  /* -------------------------------------------------------- mobile (site) */
  function initMobileNav() {
    const nav = $('#mobileNav');
    if (!nav) return;

    const open = () => nav.classList.add('open');
    const close = () => nav.classList.remove('open');

    const burger = $('[data-mobile-nav-toggle]');
    if (burger) burger.addEventListener('click', open);
    $$('[data-mobile-nav-close]', nav).forEach((el) => el.addEventListener('click', close));
    nav.addEventListener('click', (e) => { if (e.target === nav) close(); });
  }

  /* ------------------------------------------------------------- dropdown */
  function initDropdowns() {
    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-dropdown]');

      $$('.dropdown.open').forEach((dd) => {
        if (!trigger || dd !== trigger.closest('.dropdown')) dd.classList.remove('open');
      });

      if (trigger) {
        const dd = trigger.closest('.dropdown');
        if (dd) {
          e.preventDefault();
          dd.classList.toggle('open');
          if (dd.classList.contains('open') && dd.dataset.dropdown === 'notifications') {
            loadNotifications();
          }
        }
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') $$('.dropdown.open').forEach((dd) => dd.classList.remove('open'));
    });
  }

  /* --------------------------------------------------------------- toasts */
  function toast(message, type = 'info', timeout = 6000) {
    let stack = $('.toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'toast-stack';
      document.body.appendChild(stack);
    }

    const icons = {
      success: 'check-circle',
      error: 'x-circle',
      warning: 'alert',
      info: 'info',
    };

    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    el.innerHTML =
      `<svg class="icon"><use href="#i-${icons[type] || 'info'}"/></svg>` +
      `<span></span>` +
      `<button class="toast-close" aria-label="Dismiss">&times;</button>`;
    el.querySelector('span').textContent = message;
    stack.appendChild(el);

    const remove = () => {
      el.classList.add('leaving');
      setTimeout(() => el.remove(), 220);
    };

    el.querySelector('.toast-close').addEventListener('click', remove);
    if (timeout) setTimeout(remove, timeout);
  }

  function initFlashToasts() {
    $$('[data-flash]').forEach((el) => {
      const type = el.dataset.flashType || (el.dataset.flash === 'error' ? 'error' : el.dataset.flash);
      toast(el.dataset.flash, type === 'error' ? 'error' : type, 7000);
      el.remove();
    });
  }

  /* --------------------------------------------------------------- modals */
  function initModals() {
    document.addEventListener('click', (e) => {
      const opener = e.target.closest('[data-modal]');
      if (opener) {
        e.preventDefault();
        const modal = $(opener.dataset.modal);
        if (modal) typeof modal.showModal === 'function' ? modal.showModal() : modal.setAttribute('open', '');
      }

      const closer = e.target.closest('[data-modal-close]');
      if (closer) {
        const modal = closer.closest('dialog');
        if (modal) typeof modal.close === 'function' ? modal.close() : modal.removeAttribute('open');
      }
    });

    // Backdrop click closes.
    $$('dialog.modal').forEach((modal) => {
      modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.close();
      });
    });
  }

  /* ---------------------------------------------------------- confirmations */
  function initConfirms() {
    document.addEventListener('submit', (e) => {
      const msg = e.target.dataset?.confirm;
      if (msg && !window.confirm(msg)) {
        e.preventDefault();
        e.stopImmediatePropagation();
      }
    });

    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[data-confirm], button[data-confirm]');
      if (link && !window.confirm(link.dataset.confirm)) {
        e.preventDefault();
        e.stopImmediatePropagation();
      }
    });
  }

  /* --------------------------------------------------- table quick filter */
  function initTableFilters() {
    $$('[data-table-filter]').forEach((input) => {
      const table = $(input.dataset.tableFilter);
      if (!table) return;

      input.addEventListener('input', () => {
        const term = input.value.trim().toLowerCase();
        $$('tbody tr', table).forEach((row) => {
          row.style.display = !term || row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
      });
    });
  }

  /* ---------------------------------------------------- notification bell */
  async function loadNotifications() {
    const list = $('#notifList');
    const badge = $('#notifBadge');
    if (!list) return;

    try {
      const res = await fetch('/notifications/recent', {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
      });
      if (!res.ok) return;

      const data = await res.json();

      if (badge) {
        badge.textContent = data.unread > 99 ? '99+' : data.unread;
        badge.classList.toggle('hidden', !data.unread);
      }

      if (!data.notifications.length) {
        list.innerHTML = '<div class="notif-item"><div><div class="ni-title">All caught up</div><div class="ni-msg">No notifications yet.</div></div></div>';
        return;
      }

      list.innerHTML = data.notifications
        .map((n) => {
          const inner =
            `<div class="flex-1">` +
            `<div class="ni-title">${escapeHtml(n.title)}</div>` +
            `<div class="ni-msg">${escapeHtml(n.message)}</div>` +
            `<div class="ni-time">${escapeHtml(n.created_at)}</div>` +
            `</div>`;
          return n.url
            ? `<a class="notif-item ${n.read ? '' : 'unread'}" href="${escapeHtml(n.url)}">${inner}</a>`
            : `<div class="notif-item ${n.read ? '' : 'unread'}">${inner}</div>`;
        })
        .join('');
    } catch (_) {
      /* offline or session expired — keep the current list */
    }
  }

  function initNotificationBell() {
    if ($('#notifList')) loadNotifications();

    const markAll = $('[data-notif-read-all]');
    if (markAll) {
      markAll.addEventListener('click', async () => {
        try {
          await fetch(markAll.dataset.notifReadAll, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]')?.content || '',
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
          });
          loadNotifications();
        } catch (_) { /* ignore */ }
      });
    }
  }

  /* ------------------------------------------------------------ exam timer */
  function initExamTimer() {
    const timer = $('[data-exam-timer]');
    if (!timer) return;

    const expiresAt = new Date(timer.dataset.examTimer).getTime();
    const form = $('#examSubmitForm');

    function render() {
      const left = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
      const m = String(Math.floor(left / 60)).padStart(2, '0');
      const s = String(left % 60).padStart(2, '0');
      timer.textContent = `${m}:${s}`;

      timer.classList.toggle('warning', left <= 300 && left > 60);
      timer.classList.toggle('danger', left <= 60);

      if (left <= 0) {
        clearInterval(iv);
        if (form) {
          toast('Time is up — submitting your attempt…', 'warning', 4000);
          form.submit();
        }
      }
    }

    render();
    const iv = setInterval(render, 1000);
  }

  /* ------------------------------------------------- exam option selection */
  function initExamOptions() {
    $$('.eq-option').forEach((opt) => {
      opt.addEventListener('click', () => {
        const group = opt.closest('.eq-options');
        $$('.eq-option', group).forEach((o) => o.classList.remove('selected'));
        opt.classList.add('selected');
        const input = $('input', opt);
        if (input) input.checked = true;
      });
    });
  }

  /* ---------------------------------------------------- question builder */
  function initQuestionBuilder() {
    const container = $('#questionsContainer');
    const template = $('#questionTemplate');
    const addBtn = $('[data-add-question]');
    if (!container || !template || !addBtn) return;

    function renumber() {
      $$('.qb-item', container).forEach((item, idx) => {
        const num = $('.qb-num', item);
        if (num) num.textContent = idx + 1;
      });
    }

    /* Keeps nested option names (questions[N][options][j][option_text]) and
       the correct-answer radio values aligned with the visible row order. */
    function renumberOptions(item) {
      $$('.qb-option', item).forEach((row, idx) => {
        const text = $$('input', row).find((i) => i.type !== 'radio');
        if (text) {
          text.setAttribute('name', text.getAttribute('name').replace(/\[options\]\[\d+\]/, `[options][${idx}]`));
        }
        const radio = $('input[type="radio"]', row);
        if (radio) radio.value = String(idx);
      });
    }

    addBtn.addEventListener('click', () => {
      const index = $$('.qb-item', container).length;
      const node = template.content.cloneNode(true);
      const item = $('.qb-item', node);

      $$('[name]', node).forEach((input) => {
        const name = input.getAttribute('name');
        if (name) input.setAttribute('name', name.replace(/__INDEX__/g, index));
      });

      container.appendChild(item);
      renumber();
      item.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    /* Delegated so dynamically added questions work without rebinding. */
    container.addEventListener('click', (e) => {
      const removeQ = e.target.closest('[data-remove-question]');
      if (removeQ) {
        if ($$('.qb-item', container).length <= 1) {
          toast('An exam needs at least one question.', 'warning');
          return;
        }
        removeQ.closest('.qb-item').remove();
        renumber();
        return;
      }

      const removeOpt = e.target.closest('[data-remove-option]');
      if (removeOpt) {
        const item = removeOpt.closest('.qb-item');
        if ($$('.qb-option', item).length <= 2) {
          toast('Each question needs at least two options.', 'warning');
          return;
        }
        removeOpt.closest('.qb-option').remove();
        renumberOptions(item);
        return;
      }

      const addOpt = e.target.closest('[data-add-option]');
      if (addOpt) {
        const item = addOpt.closest('.qb-item');
        const rows = $$('.qb-option', item);
        if (rows.length >= 6) {
          toast('A question can have at most six options.', 'warning');
          return;
        }
        const clone = rows[rows.length - 1].cloneNode(true);
        $$('input', clone).forEach((input) => {
          if (input.type === 'radio') input.checked = false;
          else input.value = '';
        });
        item.insertBefore(clone, addOpt);
        renumberOptions(item);
      }
    });

    $$('.qb-item', container).forEach(renumberOptions);
    renumber();
  }

  /* ------------------------------------------------------- star rating UI */
  function initStars() {
    $$('.stars-input input').forEach((input) => {
      input.addEventListener('change', () => {
        const value = input.value;
        const wrap = input.closest('.stars-input');
        $$('label', wrap).forEach((label) => {
          label.style.color = Number(label.htmlFor.replace(/\D+/g, '')) <= Number(value)
            ? 'var(--warning-500)' : '';
        });
      });
    });
  }

  /* --------------------------------------------------------- file preview */
  function initFilePreviews() {
    $$('[data-file-preview]').forEach((input) => {
      const target = $(input.dataset.filePreview);
      if (!target) return;

      input.addEventListener('change', () => {
        const file = input.files && input.files[0];
        if (!file) return;

        if (target.type === 'image' || /^image\//.test(file.type)) {
          const reader = new FileReader();
          reader.onload = (e) => { target.src = e.target.result; target.classList.remove('hidden'); };
          reader.readAsDataURL(file);
        } else {
          target.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
          target.classList.remove('hidden');
        }
      });
    });

    // file-drop styling: clicking the box opens the picker
    $$('.file-drop').forEach((drop) => {
      drop.addEventListener('click', () => $('input[type="file"]', drop)?.click());
    });
  }

  /* --------------------------------------------------------- copy buttons */
  function initCopy() {
    $$('[data-copy]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(btn.dataset.copy);
          toast('Copied to clipboard.', 'success', 2500);
        } catch (_) {
          toast('Copying is not available in this browser.', 'warning');
        }
      });
    });
  }

  /* -------------------------------------------------------- navbar scroll */
  function initNavbarScroll() {
    const navbar = $('.navbar');
    if (!navbar) return;
    const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 8);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------- helpers */
  function escapeHtml(str) {
    return String(str ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#039;');
  }

  /* ---------------------------------------------------------------- boot */
  document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initSidebar();
    initMobileNav();
    initDropdowns();
    initFlashToasts();
    initModals();
    initConfirms();
    initTableFilters();
    initNotificationBell();
    initExamTimer();
    initExamOptions();
    initQuestionBuilder();
    initStars();
    initFilePreviews();
    initCopy();
    initNavbarScroll();
  });

  window.Wazifiq = { toast };
})();