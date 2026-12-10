document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.querySelector('input[name="q"]');
  if (!searchInput || !searchInput.form) return;

  // The native "x" clear button on a `type="search"` input fires a `search`
  // event (it also fires on Enter). Only act when it left the field empty,
  // so clearing it re-submits the form and the server drops the stale results.
  searchInput.addEventListener('search', function () {
    if (searchInput.value.trim() === '') {
      searchInput.form.submit();
    }
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  document.querySelectorAll('.js-forum-like').forEach((button) => {
    button.addEventListener('click', async () => {
      const likeUrl = button.getAttribute('data-like-url');
      if (!likeUrl) return;

      try {
        const res = await fetch(likeUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token || '',
            'Accept': 'application/json',
          },
        });

        if (!res.ok) return;
        const data = await res.json();

        const icon = button.querySelector('.material-symbols-outlined');
        const count = button.querySelector('[data-like-count]');

        button.classList.toggle('is-active', data.liked);
        button.classList.toggle('text-rose-500', data.liked);
        button.classList.toggle('text-slate-500', !data.liked);
        button.classList.toggle('dark:text-slate-400', !data.liked);
        button.classList.toggle('hover:text-rose-500', !data.liked);
        if (icon) {
          icon.textContent = data.liked ? 'favorite' : 'favorite_border';
        }
        if (count) {
          count.textContent = String(data.likes_count);
        }
      } catch (e) {
        // ignore client-side errors
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const root = document.querySelector('[data-contribute-tabs]');
  if (!root) return;

  const buttons = root.querySelectorAll('[data-contribute-tab-button]');
  const panels = root.querySelectorAll('[data-contribute-tab-panel]');
  const initialTab = root.dataset.initialTab || 'article';

  const setActiveTab = (activeTab) => {
    buttons.forEach((button) => {
      const isActive = button.dataset.contributeTabButton === activeTab;
      button.classList.toggle('bg-brand-blue-light', isActive);
      button.classList.toggle('text-white', isActive);
      button.classList.toggle('shadow-md', isActive);
      button.classList.toggle('border-transparent', isActive);
      button.classList.toggle('bg-transparent', !isActive);
      button.classList.toggle('text-slate-500', !isActive);
      button.classList.toggle('dark:text-slate-300', !isActive);
      button.classList.toggle('hover:bg-white/70', !isActive);
      button.classList.toggle('dark:hover:bg-slate-700/70', !isActive);
    });

    panels.forEach((panel) => {
      panel.classList.toggle('hidden', panel.dataset.contributeTabPanel !== activeTab);
    });
  };

  buttons.forEach((button) => {
    button.addEventListener('click', function () {
      setActiveTab(this.dataset.contributeTabButton);
    });
  });

  setActiveTab(initialTab);
});
