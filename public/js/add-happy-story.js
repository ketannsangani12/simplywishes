document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('happy-story-form');
  if (!form) return;

  const wishSelect = form.querySelector('[name="wish_id"]');
  const imageInput = form.querySelector('[name="story_image_upload"]');
  const errorWish = form.querySelector('[data-error-for="wish_id"]');
  const errorImage = form.querySelector('[data-error-for="story_image_choice"]');
  const hasCurrentImage = form.hasAttribute('data-has-current-image');

  form.addEventListener('submit', function (event) {
    let valid = true;
    const selectedDefault = form.querySelector('[name="story_image_default"]:checked');
    const hasUpload = !!(imageInput && imageInput.files && imageInput.files.length > 0);
    const hasDefault = !!selectedDefault;
    const removeImage = !!form.querySelector('[name="remove_image"]:checked');

    if (!wishSelect || !wishSelect.value) {
      valid = false;
      if (errorWish) errorWish.classList.remove('hidden');
    } else if (errorWish) {
      errorWish.classList.add('hidden');
    }

    if (hasUpload && hasDefault) {
      valid = false;
      if (errorImage) errorImage.classList.remove('hidden');
    } else if (!hasUpload && !hasDefault && (!hasCurrentImage || removeImage)) {
      valid = false;
      if (errorImage) errorImage.classList.remove('hidden');
    } else if (errorImage) {
      errorImage.classList.add('hidden');
    }

    if (!valid) {
      event.preventDefault();
    }
  });
});
