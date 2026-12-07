/* Native details works without JavaScript; enhance dismissal and ID copying. */
(() => {
  'use strict';
  const init = () => {
  const widget = document.getElementById('rfmc-widget');
  if (!widget) return;
  const trigger = widget.querySelector('.rfmc-trigger');
  trigger.setAttribute('aria-expanded', String(widget.open));
  const closeButton = widget.querySelector('.rfmc-close');
  const status = widget.querySelector('.rfmc-status');
  const mobile = window.matchMedia('(max-width: 800px)');
  const close = (restoreFocus = false) => {
    widget.open = false;
    trigger.setAttribute('aria-expanded', 'false');
    if (restoreFocus) trigger.focus();
  };
  widget.addEventListener('toggle', () => {
    trigger.setAttribute('aria-expanded', String(widget.open));
    if (!widget.open) status.textContent = '';
  });
  closeButton.addEventListener('click', () => close(true));
  document.addEventListener('click', event => {
    if (widget.open && !widget.contains(event.target)) close();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && widget.open) {
      event.preventDefault();
      close(true);
    }
  });
  widget.querySelectorAll('a').forEach(link => link.addEventListener('click', () => close()));
  const copy = widget.querySelector('.rfmc-copy');
  if (copy) copy.addEventListener('click', async () => {
    try {
      if (!navigator.clipboard) throw new Error('Clipboard unavailable');
      await navigator.clipboard.writeText(copy.dataset.wechatId);
      status.textContent = 'شناسه ویچت کپی شد.';
    } catch (_) {
      status.textContent = 'شناسه نمایش‌داده‌شده را کپی و در ویچت جست‌وجو کنید.';
    }
  });
  const resize = event => { if (!event.matches) close(); };
  if (mobile.addEventListener) mobile.addEventListener('change', resize);
  else mobile.addListener(resize);
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
