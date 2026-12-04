<?php
$initialFlash = function_exists('consumeFlash') ? consumeFlash() : null;
?>
<style>
  #globalLoadingOverlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 99998;
    display: none;
    align-items: center;
    justify-content: center;
    animation: posFadeIn 0.18s ease-out;
  }
  #globalLoadingOverlay.show {
    display: flex;
  }
  .pos-loader-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 26px 34px;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
    text-align: center;
    min-width: 230px;
  }
  .pos-spinner-ring {
    width: 48px;
    height: 48px;
    margin: 0 auto 14px;
    border: 4px solid #e2e8f0;
    border-top-color: #2563eb;
    border-right-color: #0f172a;
    border-radius: 50%;
    animation: posSpin 0.75s linear infinite;
  }
  #globalToastContainer {
    position: fixed;
    top: 72px;
    right: 20px;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-width: 360px;
    width: calc(100vw - 32px);
    pointer-events: none;
  }
  .pos-toast {
    pointer-events: auto;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
    border-left: 5px solid #2563eb;
    padding: 13px 14px;
    display: flex;
    align-items: flex-start;
    gap: 11px;
    position: relative;
    overflow: hidden;
    animation: posSlideIn 0.28s cubic-bezier(0.21, 1.02, 0.73, 1);
  }
  .pos-toast.pos-toast-success { border-left-color: #16a34a; }
  .pos-toast.pos-toast-error   { border-left-color: #dc2626; }
  .pos-toast.pos-toast-warning { border-left-color: #d97706; }
  .pos-toast.pos-toast-info    { border-left-color: #2563eb; }
  .pos-toast-icon {
    font-size: 1.25rem;
    line-height: 1;
    margin-top: 2px;
  }
  .pos-toast-success .pos-toast-icon { color: #16a34a; }
  .pos-toast-error .pos-toast-icon   { color: #dc2626; }
  .pos-toast-warning .pos-toast-icon { color: #d97706; }
  .pos-toast-info .pos-toast-icon    { color: #2563eb; }
  .pos-toast-body {
    flex: 1;
    min-width: 0;
  }
  .pos-toast-title {
    font-weight: 700;
    font-size: 0.9rem;
    color: #0f172a;
    margin-bottom: 2px;
  }
  .pos-toast-msg {
    font-size: 0.82rem;
    color: #475569;
    word-break: break-word;
  }
  .pos-toast-close {
    border: none;
    background: transparent;
    color: #94a3b8;
    font-size: 1rem;
    line-height: 1;
    padding: 2px 4px;
    cursor: pointer;
  }
  .pos-toast-close:hover { color: #0f172a; }
  .pos-toast-progress {
    position: absolute;
    left: 0;
    bottom: 0;
    height: 3px;
    width: 100%;
    background: rgba(148, 163, 184, 0.25);
  }
  .pos-toast-progress > span {
    display: block;
    height: 100%;
    width: 100%;
    background: currentColor;
    animation: posProgress 4.5s linear forwards;
  }
  .pos-toast-success .pos-toast-progress > span { color: #16a34a; }
  .pos-toast-error .pos-toast-progress > span   { color: #dc2626; }
  .pos-toast-warning .pos-toast-progress > span { color: #d97706; }
  .pos-toast-info .pos-toast-progress > span    { color: #2563eb; }
  @keyframes posSpin {
    to { transform: rotate(360deg); }
  }
  @keyframes posFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  @keyframes posSlideIn {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 1; transform: translateX(0); }
  }
  @keyframes posProgress {
    from { width: 100%; }
    to { width: 0%; }
  }
</style>

<div id="globalLoadingOverlay" aria-hidden="true">
  <div class="pos-loader-card">
    <div class="pos-spinner-ring"></div>
    <div class="fw-bold text-dark" id="globalLoadingText">Sedang memproses...</div>
    <small class="text-muted">Mohon tunggu sebentar</small>
  </div>
</div>

<div id="globalToastContainer" aria-live="polite"></div>

<script>
(function () {
  var overlay = document.getElementById('globalLoadingOverlay');
  var loadingTextEl = document.getElementById('globalLoadingText');
  var toastContainer = document.getElementById('globalToastContainer');

  window.showLoading = function (text) {
    if (loadingTextEl) {
      loadingTextEl.textContent = text || 'Sedang memproses...';
    }
    if (overlay) {
      overlay.classList.add('show');
    }
  };

  window.hideLoading = function () {
    if (overlay) {
      overlay.classList.remove('show');
    }
  };

  window.showNotify = function (type, title, message) {
    if (!toastContainer) return;
    var validTypes = {
      success: 'bi-check-circle-fill',
      error: 'bi-x-circle-fill',
      warning: 'bi-exclamation-triangle-fill',
      info: 'bi-info-circle-fill'
    };
    var safeType = validTypes[type] ? type : 'info';

    var toast = document.createElement('div');
    toast.className = 'pos-toast pos-toast-' + safeType;

    var iconWrap = document.createElement('div');
    iconWrap.className = 'pos-toast-icon';
    var icon = document.createElement('i');
    icon.className = 'bi ' + validTypes[safeType];
    iconWrap.appendChild(icon);

    var body = document.createElement('div');
    body.className = 'pos-toast-body';
    var titleEl = document.createElement('div');
    titleEl.className = 'pos-toast-title';
    titleEl.textContent = title || 'Notifikasi';
    var msgEl = document.createElement('div');
    msgEl.className = 'pos-toast-msg';
    msgEl.textContent = message || '';
    body.appendChild(titleEl);
    if (message) {
      body.appendChild(msgEl);
    }

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'pos-toast-close';
    closeBtn.innerHTML = '&times;';
    closeBtn.onclick = function () {
      if (toast.parentNode) toast.parentNode.removeChild(toast);
    };

    var progress = document.createElement('div');
    progress.className = 'pos-toast-progress';
    progress.appendChild(document.createElement('span'));

    toast.appendChild(iconWrap);
    toast.appendChild(body);
    toast.appendChild(closeBtn);
    toast.appendChild(progress);
    toastContainer.appendChild(toast);

    setTimeout(function () {
      if (toast.parentNode) {
        toast.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        setTimeout(function () {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 260);
      }
    }, 4500);
  };

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || form.hasAttribute('data-no-loading') || form.target === '_blank') {
      return;
    }
    setTimeout(function () {
      if (!e.defaultPrevented) {
        window.showLoading(form.getAttribute('data-loading-text') || 'Sedang memproses...');
      }
    }, 0);
  });

  document.addEventListener('click', function (e) {
    var link = e.target && e.target.closest ? e.target.closest('a[data-loading]') : null;
    if (link && !e.defaultPrevented && link.target !== '_blank') {
      window.showLoading(link.getAttribute('data-loading-text') || 'Memuat halaman...');
    }
  });

  window.addEventListener('pageshow', function () {
    window.hideLoading();
  });

  var initialFlash = <?= json_encode($initialFlash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  if (initialFlash && (initialFlash.title || initialFlash.message)) {
    window.addEventListener('DOMContentLoaded', function () {
      window.showNotify(initialFlash.type || 'info', initialFlash.title || 'Info', initialFlash.message || '');
    });
  }
})();
</script>
