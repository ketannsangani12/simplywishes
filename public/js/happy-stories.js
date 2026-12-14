document.addEventListener('DOMContentLoaded', function () {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  document.querySelectorAll('.js-story-like').forEach((button) => {
    button.addEventListener('click', async () => {
      const happyStoryId = button.getAttribute('data-happy-story-id');
      if (!happyStoryId) return;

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
          body: JSON.stringify({ happy_story_id: happyStoryId, type: 'like' }),
        });

        if (res.ok) {
          const icon = button.querySelector('.material-symbols-outlined');
          const count = button.querySelector('[data-like-count]');
          const currentCount = Number.parseInt(count?.textContent || '0', 10);

          button.classList.toggle('is-active', !isActive);
          button.classList.toggle('text-rose-500', !isActive);
          button.classList.toggle('hover:text-rose-500', isActive);
          if (icon) {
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
});
