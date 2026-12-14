document.addEventListener('change', (event) => {
  const select = event.target;
  if (select instanceof HTMLSelectElement && select.hasAttribute('data-submit-on-change')) {
    select.form.submit();
  }
});

document.addEventListener('submit', (event) => {
  const message = event.target.dataset.confirmMessage;
  if (message && !window.confirm(message)) {
    event.preventDefault();
  }
});
