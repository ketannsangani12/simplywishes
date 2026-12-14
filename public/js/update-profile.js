document.addEventListener('DOMContentLoaded', () => {
  const countrySelect = document.getElementById('country');
  const stateSelect = document.getElementById('state');
  const citySelect = document.getElementById('city');
  const avatarInput = document.getElementById('avatar-input');
  const profilePreview = document.getElementById('profile-preview');
  const profilePlaceholder = document.getElementById('profile-placeholder');
  const removeAvatar = document.getElementById('remove-avatar');
  const defaultAvatarInputs = document.querySelectorAll('input[name="avatar-default"]');
  const statesUrlTemplate = countrySelect.dataset.statesUrl;
  const citiesUrlTemplate = stateSelect.dataset.citiesUrl;
  let selectedStateId = stateSelect.dataset.selectedId;
  let selectedCityId = citySelect.dataset.selectedId;

  const showProfilePlaceholder = () => {
    profilePreview?.classList.add('hidden');
    profilePreview?.removeAttribute('src');
    profilePlaceholder?.classList.remove('hidden');
  };

  const showProfileImage = (src) => {
    if (!src) {
      showProfilePlaceholder();
      return;
    }

    profilePreview.src = src;
    profilePreview.classList.remove('hidden');
    profilePlaceholder?.classList.add('hidden');
  };

  const resetSelect = (select, placeholder) => {
    select.innerHTML = `<option value="">${placeholder}</option>`;
  };

  const populate = (select, items, selectedId = '') => {
    items.forEach((item) => {
      const option = document.createElement('option');
      option.value = item.id;
      option.textContent = item.name;
      if (String(item.id) === String(selectedId)) {
        option.selected = true;
      }
      select.appendChild(option);
    });
  };

  const loadStates = async (countryId) => {
    resetSelect(stateSelect, '--Select State--');
    resetSelect(citySelect, '--Select City--');
    stateSelect.disabled = true;
    citySelect.disabled = true;

    if (!countryId) {
      return;
    }

    const response = await fetch(statesUrlTemplate.replace('__ID__', countryId));
    const states = await response.json();
    populate(stateSelect, states, selectedStateId);
    stateSelect.disabled = false;

    if (selectedStateId) {
      await loadCities(selectedStateId);
    }
  };

  const loadCities = async (stateId) => {
    resetSelect(citySelect, '--Select City--');
    citySelect.disabled = true;

    if (!stateId) {
      return;
    }

    const response = await fetch(citiesUrlTemplate.replace('__ID__', stateId));
    const cities = await response.json();
    populate(citySelect, cities, selectedCityId);
    citySelect.disabled = false;
  };

  countrySelect.addEventListener('change', (event) => {
    selectedStateId = '';
    selectedCityId = '';
    loadStates(event.target.value);
  });

  stateSelect.addEventListener('change', (event) => {
    selectedCityId = '';
    loadCities(event.target.value);
  });

  avatarInput?.addEventListener('change', () => {
    if (avatarInput.files && avatarInput.files[0]) {
      const reader = new FileReader();
      reader.onload = (e) => {
        showProfileImage(e.target.result);
      };
      reader.readAsDataURL(avatarInput.files[0]);
      removeAvatar.checked = false;
    }
  });

  removeAvatar?.addEventListener('change', () => {
    if (removeAvatar.checked) {
      showProfilePlaceholder();
      avatarInput.value = '';
      defaultAvatarInputs.forEach((input) => {
        input.checked = false;
      });
    }
  });

  defaultAvatarInputs.forEach((input) => {
    input.addEventListener('change', () => {
      if (input.checked) {
        showProfileImage(input.closest('label')?.querySelector('img')?.src);
        removeAvatar.checked = false;
        avatarInput.value = '';
      }
    });
  });

  if (countrySelect.value) {
    loadStates(countrySelect.value);
  }

  const deleteModal = document.getElementById('delete-account-modal');
  const openDeleteModal = document.getElementById('open-delete-account');
  const cancelDeleteModal = document.getElementById('cancel-delete-account');
  const deletePasswordInput = document.getElementById('delete-password');

  const showDeleteModal = () => {
    deleteModal?.classList.remove('hidden');
    deleteModal?.classList.add('flex');
    deletePasswordInput?.focus();
  };

  const hideDeleteModal = () => {
    deleteModal?.classList.add('hidden');
    deleteModal?.classList.remove('flex');
    // Start fresh next time: drop the "incorrect password" error from the
    // last failed attempt and the password typed for it.
    document.getElementById('delete-password-error')?.remove();
    if (deletePasswordInput) deletePasswordInput.value = '';
  };

  openDeleteModal?.addEventListener('click', showDeleteModal);
  cancelDeleteModal?.addEventListener('click', hideDeleteModal);
  deleteModal?.addEventListener('click', (event) => {
    if (event.target === deleteModal) {
      hideDeleteModal();
    }
  });

  if (deleteModal?.hasAttribute('data-open-on-load')) {
    showDeleteModal();
  }
});
