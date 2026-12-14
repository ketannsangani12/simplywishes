document.addEventListener('DOMContentLoaded', function () {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  document.querySelectorAll('.js-activity').forEach((button) => {
    button.addEventListener('click', async () => {
      const happyStoryId = button.getAttribute('data-happy-story-id');
      const type = button.getAttribute('data-activity');
      if (!happyStoryId || !type) return;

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
          body: JSON.stringify({ happy_story_id: happyStoryId, type }),
        });

          if (res.ok) {
            const icon = button.querySelector('.material-icons');
            const count = button.querySelector('[data-like-count]');
            const currentCount = Number.parseInt(count?.textContent || '0', 10);
            button.classList.toggle('is-active', !isActive);
            button.classList.toggle('ring-2', !isActive);
            button.classList.toggle('ring-rose-400/70', !isActive);
            button.classList.toggle('text-rose-500', !isActive);
            if (icon) {
              icon.classList.toggle('text-rose-500', !isActive);
              icon.textContent = isActive ? 'favorite_border' : 'favorite';
            }
            if (count) {
              count.textContent = String(isActive ? Math.max(0, currentCount - 1) : currentCount + 1);
            }
          }
      } catch (e) {
        // ignore client-side errors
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
      const storyId = shareBtn?.getAttribute('data-happy-story-id');
      const storyTitle = shareBtn?.getAttribute('data-happy-story-title') || 'Happy Story';
      if (!storyId) return;
      const url = `${window.location.origin}/happy-stories/${storyId}`;
      const encodedUrl = encodeURIComponent(url);
      const encodedText = encodeURIComponent(`Check out this happy story: ${storyTitle}`);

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

  document.querySelectorAll('.js-edit-toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const target = document.getElementById(button.getAttribute('data-edit-target'));
      if (!target) return;
      target.classList.toggle('hidden');
    });
  });

  document.querySelectorAll('.js-edit-cancel').forEach((button) => {
    button.addEventListener('click', () => {
      button.closest('.js-edit-form')?.classList.add('hidden');
    });
  });

  document.querySelectorAll('.js-reply-toggle').forEach((button) => {
    button.addEventListener('click', () => {
      const target = document.getElementById(button.getAttribute('data-reply-target'));
      if (!target) return;
      target.classList.toggle('hidden');
    });
  });

  document.querySelectorAll('.js-reply-cancel').forEach((button) => {
    button.addEventListener('click', () => {
      button.closest('.js-reply-form')?.classList.add('hidden');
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
      const reported = form.dataset.reported === 'true';
      if (reported) {
        event.preventDefault();
        return;
      }

      const label = form.dataset.reportLabel || 'content';
      const confirmed = window.confirm(`Are you sure you want to report this ${label}?`);
      if (!confirmed) {
        event.preventDefault();
      }
    });
  });

});
