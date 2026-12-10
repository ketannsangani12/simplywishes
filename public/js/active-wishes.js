document.addEventListener('DOMContentLoaded', () => {
  const tabs = document.querySelectorAll('[data-tabs] [data-tab]');
  const panels = document.querySelectorAll('[data-panel]');
  const searchInput = document.getElementById('active-wishes-search');
  const searchButton = document.getElementById('active-wishes-search-btn');
  const emptyState = document.querySelector('[data-search-empty]');
  const page = document.querySelector('main[data-activities-store-url]');
  if (!tabs.length || !panels.length) return;

  const getCardText = (card) => (card.textContent || '').toLowerCase();

  const matchesTypeFilter = (card) => {
    const panel = card.closest('[data-panel]')?.getAttribute('data-panel');
    if (panel === 'current-wishes') {
      const wishType = document.getElementById('wish-type-filter')?.value || 'all';
      const type = card.getAttribute('data-wish-type');
      return wishType === 'all' || type === wishType;
    }

    if (panel === 'current-donations') {
      const donationType = document.getElementById('donation-type-filter')?.value || 'all';
      const type = card.getAttribute('data-donation-type');
      return donationType === 'all' || type === donationType;
    }

    return true;
  };

  const applySearchAndFilters = () => {
    const term = searchInput?.value.trim().toLowerCase() || '';
    const cards = document.querySelectorAll('[data-wish-type], [data-donation-type]');
    let visibleCount = 0;

    cards.forEach((card) => {
      const matchesSearch = !term || getCardText(card).includes(term);
      const matchesFilters = matchesTypeFilter(card);
      const show = matchesSearch && matchesFilters;
      card.classList.toggle('hidden', !show);

      if (show) {
        visibleCount += 1;
      }
    });

    if (emptyState) {
      emptyState.classList.toggle('hidden', visibleCount !== 0);
    }
  };

  const setActive = (tabKey) => {
    tabs.forEach((tab) => {
      const isActive = tab.getAttribute('data-tab') === tabKey;
      tab.classList.toggle('font-semibold', isActive);
      tab.classList.toggle('text-primary', isActive);
      tab.classList.toggle('border-primary', isActive);
      tab.classList.toggle('font-medium', !isActive);
      tab.classList.toggle('text-subtle-light', !isActive);
      tab.classList.toggle('dark:text-subtle-dark', !isActive);
      tab.classList.toggle('border-transparent', !isActive);
    });

    panels.forEach((panel) => {
      panel.classList.toggle('hidden', panel.getAttribute('data-panel') !== tabKey);
    });

    applySearchAndFilters();
  };

  const validTabs = new Set(Array.from(tabs, (tab) => tab.getAttribute('data-tab')));

  const getInitialTab = () => {
    const hashTab = window.location.hash.replace('#', '');
    return validTabs.has(hashTab) ? hashTab : 'current-wishes';
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', (event) => {
      event.preventDefault();
      const tabKey = tab.getAttribute('data-tab');
      setActive(tabKey);
      window.location.hash = tabKey;
    });
  });

  setActive(getInitialTab());

  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  document.querySelectorAll('.js-activity').forEach((button) => {
    button.addEventListener('click', async () => {
      const wishId = button.getAttribute('data-wish-id');
      const donationId = button.getAttribute('data-donation-id');
      const type = button.getAttribute('data-activity');
      if ((!wishId && !donationId) || !type) return;
      try {
        const isActive = button.classList.contains('is-active');
        const endpoint = isActive ? page?.dataset.activitiesDestroyUrl : page?.dataset.activitiesStoreUrl;
        const method = isActive ? 'DELETE' : 'POST';
        if (!endpoint) return;

        const res = await fetch(endpoint, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({ wish_id: wishId || null, donation_id: donationId || null, type }),
        });
        if (res.ok) {
          const icon = button.querySelector('.material-icons');
          if (type === 'fav') {
            button.classList.toggle('is-active', !isActive);
            button.classList.toggle('ring-2', !isActive);
            button.classList.toggle('ring-primary/60', !isActive);
            button.classList.toggle('text-primary', !isActive);
            if (icon) {
              icon.classList.toggle('text-yellow-400', !isActive);
              icon.textContent = isActive ? 'bookmark_border' : 'bookmark';
            }
          }
          if (type === 'like') {
            button.classList.toggle('is-active', !isActive);
            button.classList.toggle('ring-2', !isActive);
            button.classList.toggle('ring-rose-400/70', !isActive);
            button.classList.toggle('text-rose-500', !isActive);
            if (icon) {
              icon.classList.toggle('text-rose-500', !isActive);
              icon.textContent = isActive ? 'favorite_border' : 'favorite';
            }
          }
        }
      } catch (e) {
        // ignore client errors for now
      }
    });
  });

  const closeShareMenus = () => {
    document.querySelectorAll('.share-menu').forEach((menu) => menu.classList.add('hidden'));
  };

  document.querySelectorAll('.js-share-btn').forEach((button) => {
    button.addEventListener('click', (event) => {
      event.stopPropagation();
      const menu = button.parentElement?.querySelector('.share-menu');
      if (!menu) return;
      const isHidden = menu.classList.contains('hidden');
      closeShareMenus();
      if (isHidden) {
        menu.classList.remove('hidden');
      }
    });
  });

  document.querySelectorAll('.share-menu [data-share-channel]').forEach((item) => {
    item.addEventListener('click', async (event) => {
      event.stopPropagation();
      const channel = item.getAttribute('data-share-channel');
      const wrapper = item.closest('.share-menu')?.parentElement;
      const shareBtn = wrapper?.querySelector('.js-share-btn');
      const wishId = shareBtn?.getAttribute('data-wish-id');
      const donationId = shareBtn?.getAttribute('data-donation-id');
      const wishTitle = shareBtn?.getAttribute('data-wish-title') || 'Wish';
      const donationTitle = shareBtn?.getAttribute('data-donation-title') || 'Donation';
      if (!wishId && !donationId) return;
      const url = wishId
        ? `${window.location.origin}/wishes/${wishId}`
        : `${window.location.origin}/donations/${donationId}`;
      const encodedUrl = encodeURIComponent(url);
      const encodedText = encodeURIComponent(`Check out this ${wishId ? 'wish' : 'donation'}: ${wishId ? wishTitle : donationTitle}`);

      if (channel === 'facebook') {
        window.SimplyShare.facebook(url);
      } else if (channel === 'twitter') {
        window.open(`https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedText}`, '_blank', 'noopener,noreferrer');
      } else if (channel === 'instagram') {
        try {
          await navigator.clipboard.writeText(url);
          alert('Link copied. Paste it in Instagram.');
        } catch (e) {
          window.prompt('Copy this link:', url);
        }
      }

      closeShareMenus();
    });
  });

  document.addEventListener('click', () => closeShareMenus());

  const applyTypeFilters = () => {
    const wishType = document.getElementById('wish-type-filter')?.value || 'all';
    const donationType = document.getElementById('donation-type-filter')?.value || 'all';

    document.querySelectorAll('[data-panel="current-wishes"] [data-wish-type]').forEach((card) => {
      const type = card.getAttribute('data-wish-type');
      const show = wishType === 'all' || type === wishType;
      card.classList.toggle('hidden', !show);
    });

    document.querySelectorAll('[data-panel="current-donations"] [data-donation-type]').forEach((card) => {
      const type = card.getAttribute('data-donation-type');
      const show = donationType === 'all' || type === donationType;
      card.classList.toggle('hidden', !show);
    });
  };

  const wishFilter = document.getElementById('wish-type-filter');
  const donationFilter = document.getElementById('donation-type-filter');
  if (wishFilter) wishFilter.addEventListener('change', applySearchAndFilters);
  if (donationFilter) donationFilter.addEventListener('change', applySearchAndFilters);
  if (searchInput) searchInput.addEventListener('input', applySearchAndFilters);
  if (searchButton) searchButton.addEventListener('click', applySearchAndFilters);
  applySearchAndFilters();
});
