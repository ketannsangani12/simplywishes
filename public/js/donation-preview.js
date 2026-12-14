const initializeDonationPreview = () => {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  document.querySelectorAll('.js-activity').forEach((button) => {
    button.addEventListener('click', async () => {
      const donationId = button.getAttribute('data-donation-id');
      const type = button.getAttribute('data-activity');
      if (!donationId || !type) return;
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
          body: JSON.stringify({ donation_id: donationId, type }),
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
      const donationId = shareBtn?.getAttribute('data-donation-id');
      const donationTitle = shareBtn?.getAttribute('data-donation-title') || 'Donation';
      if (!donationId) return;
      const url = `${window.location.origin}/donations/${donationId}`;
      const encodedUrl = encodeURIComponent(url);
      const encodedText = encodeURIComponent(`Check out this donation: ${donationTitle}`);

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

  const acceptModal = document.querySelector('.js-accept-modal');
  const openAcceptModalButton = document.querySelector('.js-open-accept-modal');
  const acceptAgreement = document.querySelector('.js-accept-agreement');
  const acceptSubmit = document.querySelector('.js-accept-submit');

  const toggleAcceptSubmit = () => {
    if (!acceptAgreement || !acceptSubmit) {
      return;
    }

    acceptSubmit.disabled = !acceptAgreement.checked;
  };

  const closeAcceptModal = () => {
    if (!acceptModal) {
      return;
    }

    acceptModal.classList.add('hidden');
    acceptModal.classList.remove('flex');
    acceptModal.setAttribute('aria-hidden', 'true');
  };

  const openAcceptModal = () => {
    if (!acceptModal) {
      return;
    }

    acceptModal.classList.remove('hidden');
    acceptModal.classList.add('flex');
    acceptModal.setAttribute('aria-hidden', 'false');
    toggleAcceptSubmit();
  };

  openAcceptModalButton?.addEventListener('click', openAcceptModal);
  acceptAgreement?.addEventListener('change', toggleAcceptSubmit);

  document.querySelectorAll('.js-close-accept-modal').forEach((button) => {
    button.addEventListener('click', closeAcceptModal);
  });

  if (acceptModal) {
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeAcceptModal();
      }
    });
  }

  if (acceptModal?.hasAttribute('data-open-on-load')) {
    openAcceptModal();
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
  document.addEventListener('DOMContentLoaded', initializeDonationPreview, { once: true });
} else {
  initializeDonationPreview();
}
