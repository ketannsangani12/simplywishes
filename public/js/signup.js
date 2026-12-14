document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('signup-form');
  const countrySelect = document.getElementById('country');
  const stateSelect = document.getElementById('state');
  const citySelect = document.getElementById('city');
  const emailInput = document.getElementById('email');
  const firstNameInput = document.getElementById('first-name');
  const lastNameInput = document.getElementById('last-name');
  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('confirm');
  const termsInput = document.getElementById('terms');
  const termsError = document.getElementById('terms-error');
  const passwordToggleButtons = document.querySelectorAll('[data-toggle-password]');
  const statesUrlTemplate = countrySelect.dataset.statesUrl;
  const citiesUrlTemplate = stateSelect.dataset.citiesUrl;

  const fieldErrors = new Map();
  const getErrorNode = (field) => {
    if (fieldErrors.has(field)) {
      return fieldErrors.get(field);
    }
    const error = document.createElement('p');
    error.className = 'mt-1 text-sm text-red-600';
    error.setAttribute('data-js-error', '');
    field.insertAdjacentElement('afterend', error);
    fieldErrors.set(field, error);
    return error;
  };

  const setError = (field, message) => {
    const errorNode = getErrorNode(field);
    errorNode.textContent = message;
    field.classList.add('border-red-400', 'focus:ring-red-200', 'focus:border-red-400');
  };

  const clearError = (field) => {
    const errorNode = fieldErrors.get(field);
    if (errorNode) {
      errorNode.textContent = '';
    }
    field.classList.remove('border-red-400', 'focus:ring-red-200', 'focus:border-red-400');
  };

  const isEmailValid = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

  const resetSelect = (select, placeholder) => {
    select.innerHTML = `<option value="">${placeholder}</option>`;
  };

  const buildUrl = (template, id) => template.replace('__ID__', id);

  const populateOptions = (select, items) => {
    items.forEach((item) => {
      const option = document.createElement('option');
      option.value = item.id;
      option.textContent = item.name;
      select.appendChild(option);
    });
  };

  countrySelect.addEventListener('change', () => {
    const countryId = countrySelect.value;
    resetSelect(stateSelect, '--Select State--');
    resetSelect(citySelect, '--Select City--');
    stateSelect.disabled = true;
    citySelect.disabled = true;

    if (!countryId) {
      return;
    }

    fetch(buildUrl(statesUrlTemplate, countryId))
      .then((response) => response.json())
      .then((states) => {
        resetSelect(stateSelect, '--Select State--');
        populateOptions(stateSelect, states);
        stateSelect.disabled = states.length === 0;
      })
      .catch(() => {
        resetSelect(stateSelect, '--Select State--');
        stateSelect.disabled = true;
      });
  });

  stateSelect.addEventListener('change', () => {
    const stateId = stateSelect.value;
    resetSelect(citySelect, '--Select City--');
    citySelect.disabled = true;

    if (!stateId) {
      return;
    }

    fetch(buildUrl(citiesUrlTemplate, stateId))
      .then((response) => response.json())
      .then((cities) => {
        resetSelect(citySelect, '--Select City--');
        populateOptions(citySelect, cities);
        citySelect.disabled = cities.length === 0;
      })
      .catch(() => {
        resetSelect(citySelect, '--Select City--');
        citySelect.disabled = true;
      });
  });

  const validateField = (field) => {
    const value = field.value.trim();
    if (!value) {
      setError(field, 'This field is required.');
      return false;
    }
    if (field === emailInput && !isEmailValid(value)) {
      setError(field, 'Please enter a valid email address.');
      return false;
    }
    if (field === confirmInput && value !== passwordInput.value.trim()) {
      setError(field, 'Passwords do not match.');
      return false;
    }
    clearError(field);
    return true;
  };

  const validateSelect = (field, message) => {
    if (!field.value) {
      setError(field, message);
      return false;
    }
    clearError(field);
    return true;
  };

  const validateTerms = () => {
    if (!termsInput.checked) {
      termsError.classList.remove('hidden');
      return false;
    }
    termsError.classList.add('hidden');
    return true;
  };

  [emailInput, firstNameInput, lastNameInput, passwordInput, confirmInput].forEach((field) => {
    field.addEventListener('blur', () => validateField(field));
    field.addEventListener('input', () => {
      if (fieldErrors.get(field)?.textContent) {
        validateField(field);
      }
    });
  });

  [countrySelect, stateSelect, citySelect].forEach((field) => {
    field.addEventListener('change', () => validateSelect(field, 'Please make a selection.'));
  });

  termsInput.addEventListener('change', () => validateTerms());

  passwordToggleButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.togglePassword);
      if (!input) {
        return;
      }

      const icon = button.querySelector('[data-icon]');
      const isPasswordVisible = input.type === 'text';

      input.type = isPasswordVisible ? 'password' : 'text';
      button.setAttribute('aria-label', isPasswordVisible ? 'Show password' : 'Hide password');

      if (icon) {
        icon.textContent = isPasswordVisible ? 'visibility' : 'visibility_off';
      }
    });
  });

  form.addEventListener('submit', (event) => {
    let isValid = true;
    let firstInvalidField = null;

    const setFirstInvalid = (field, valid) => {
      if (!valid && !firstInvalidField) {
        firstInvalidField = field;
      }
      return valid;
    };

    isValid = setFirstInvalid(emailInput, validateField(emailInput)) && isValid;
    isValid = setFirstInvalid(firstNameInput, validateField(firstNameInput)) && isValid;
    isValid = setFirstInvalid(lastNameInput, validateField(lastNameInput)) && isValid;
    isValid = setFirstInvalid(countrySelect, validateSelect(countrySelect, 'Please select a country.')) && isValid;
    isValid = setFirstInvalid(stateSelect, validateSelect(stateSelect, 'Please select a state.')) && isValid;
    isValid = setFirstInvalid(citySelect, validateSelect(citySelect, 'Please select a city.')) && isValid;
    isValid = setFirstInvalid(passwordInput, validateField(passwordInput)) && isValid;
    isValid = setFirstInvalid(confirmInput, validateField(confirmInput)) && isValid;
    isValid = setFirstInvalid(termsInput, validateTerms()) && isValid;

    if (!isValid) {
      event.preventDefault();
      if (firstInvalidField) {
        firstInvalidField.focus({ preventScroll: true });
        firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }
  });
});
