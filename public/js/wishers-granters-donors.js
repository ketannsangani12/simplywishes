document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('wishers-search-form');
  const input = document.getElementById('wishers-search-input');

  if (!form || !input) {
    return;
  }

  input.addEventListener('search', () => {
    if (input.value.trim() === '') {
      window.location.href = form.dataset.resetUrl;
    }
  });
});
