document.addEventListener('DOMContentLoaded', function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  document.querySelectorAll('.js-forum-like').forEach((button) => {
    button.addEventListener('click', async () => {
      const likeUrl = button.dataset.likeUrl;
      if (!likeUrl) return;

      try {
        const res = await fetch(likeUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken || '',
            'Accept': 'application/json',
          },
        });

        if (!res.ok) return;
        const data = await res.json();

        const icon = button.querySelector('.material-symbols-outlined');
        const count = button.querySelector('[data-like-count]');

        button.classList.toggle('is-active', data.liked);
        button.classList.toggle('bg-red-100', data.liked);
        button.classList.toggle('text-red-600', data.liked);
        button.classList.toggle('bg-slate-100', !data.liked);
        button.classList.toggle('text-slate-700', !data.liked);
        button.classList.toggle('hover:bg-slate-200', !data.liked);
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

  document.querySelectorAll('.js-reply-toggle').forEach((button) => {
    button.addEventListener('click', function () {
      const targetId = button.getAttribute('data-reply-target');
      const target = targetId ? document.getElementById(targetId) : null;
      if (!target) return;
      target.classList.toggle('hidden');
      const textarea = target.querySelector('textarea');
      if (textarea && !target.classList.contains('hidden')) {
        textarea.focus();
      }
    });
  });

  document.querySelectorAll('.js-edit-toggle').forEach((button) => {
    button.addEventListener('click', function () {
      const targetId = button.getAttribute('data-edit-target');
      const target = targetId ? document.getElementById(targetId) : null;
      if (!target) return;
      target.classList.toggle('hidden');
      const textarea = target.querySelector('textarea');
      if (textarea && !target.classList.contains('hidden')) {
        textarea.focus();
      }
    });
  });

  document.querySelectorAll('.js-comment-report-form').forEach((form) => {
    form.addEventListener('submit', function (event) {
      const confirmed = window.confirm("Are you sure you want to report this comment?\n\nReporting this comment will hide this and any other comments from this author as well as the author's profile from you and will trigger a full review by SimplyWishes.");
      if (!confirmed) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('.js-content-report-form').forEach((form) => {
    form.addEventListener('submit', function (event) {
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
      const forumId = shareBtn?.getAttribute('data-forum-id');
      const forumTitle = shareBtn?.getAttribute('data-forum-title') || 'Forum';
      if (!forumId) return;

      const url = `${window.location.origin}/forum/${forumId}`;
      const encodedUrl = encodeURIComponent(url);
      const encodedText = encodeURIComponent(`Check out this forum post: ${forumTitle}`);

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
});
