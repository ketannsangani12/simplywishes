const initializeWishPreview = () => {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  document.querySelectorAll('.js-activity').forEach((button) => {
    button.addEventListener('click', async () => {
      const wishId = button.getAttribute('data-wish-id');
      const type = button.getAttribute('data-activity');
      if (!wishId || !type) return;
      try {
        const isActive = button.classList.contains('is-active');
        const endpoint = isActive ? button.dataset.activityDestroyUrl : button.dataset.activityStoreUrl;
        const method = isActive ? 'DELETE' : 'POST';
        const res = await fetch(endpoint, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({ wish_id: wishId, type }),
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
      const wishTitle = shareBtn?.getAttribute('data-wish-title') || 'Wish';
      if (!wishId) return;
      const url = `${window.location.origin}/wishes/${wishId}`;
      const encodedUrl = encodeURIComponent(url);
      const encodedText = encodeURIComponent(`Check out this wish: ${wishTitle}`);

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

  const grantModal = document.querySelector('.js-grant-modal');
  const openGrantModalButton = document.querySelector('.js-open-grant-modal');
  const grantAgreement = document.querySelector('.js-grant-agreement');
  const grantSubmit = document.querySelector('.js-grant-submit');

  const toggleGrantSubmit = () => {
    if (!grantAgreement || !grantSubmit) {
      return;
    }

    grantSubmit.disabled = !grantAgreement.checked;
  };

  const closeGrantModal = () => {
    if (!grantModal) {
      return;
    }

    grantModal.classList.add('hidden');
    grantModal.classList.remove('flex');
    grantModal.setAttribute('aria-hidden', 'true');
  };

  const openGrantModal = () => {
    if (!grantModal) {
      return;
    }

    grantModal.classList.remove('hidden');
    grantModal.classList.add('flex');
    grantModal.setAttribute('aria-hidden', 'false');
    toggleGrantSubmit();
  };

  openGrantModalButton?.addEventListener('click', openGrantModal);
  grantAgreement?.addEventListener('change', toggleGrantSubmit);

  document.querySelectorAll('.js-close-grant-modal').forEach((button) => {
    button.addEventListener('click', closeGrantModal);
  });

  if (grantModal) {
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeGrantModal();
      }
    });
  }

  if (grantModal?.hasAttribute('data-open-on-load')) {
    openGrantModal();
  }

  document.querySelectorAll('.js-reply-toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const targetId = button.getAttribute('data-reply-target');
      if (!targetId) {
        return;
      }

      const target = document.getElementById(targetId);
      if (!target) {
        return;
      }

      target.classList.toggle('hidden');
    });
  });

  document.querySelectorAll('.js-edit-toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const targetId = button.getAttribute('data-edit-target');
      if (!targetId) {
        return;
      }

      const target = document.getElementById(targetId);
      if (!target) {
        return;
      }

      target.classList.toggle('hidden');
    });
  });

  document.querySelectorAll('.js-comment-report-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
      const confirmed = window.confirm("Are you sure you want to report this comment?\n\nReporting this comment will hide this and any other comments from this author as well as the author's profile from you and will trigger a full review by SimplyWishes.");

      if (!confirmed) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('.js-content-report-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (form.getAttribute('data-reported') === 'true') {
        event.preventDefault();
        return;
      }

      const label = form.getAttribute('data-report-label') || 'item';
      const confirmed = window.confirm(`Are you sure you want to report this ${label}?\n\nReporting this ${label} will trigger a full review by SimplyWishes.`);

      if (!confirmed) {
        event.preventDefault();
      }
    });
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeWishPreview, { once: true });
} else {
  initializeWishPreview();
}
