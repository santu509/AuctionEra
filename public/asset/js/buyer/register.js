document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('registrationForm');
  const passwordInput = document.getElementById('password');
  const confirmPasswordInput = document.getElementById('password_confirmation');
  const toggleBtn = document.getElementById('togglePasswordBtn');
  const toggleIcon = document.getElementById('togglePassIcon');

  // Drag & drop photo elements
  const dropZone = document.getElementById('dropZone');
  const triggerFile = document.getElementById('triggerFile');
  const imageInput = document.getElementById('profile_image');
  const imagePreview = document.getElementById('imagePreview');
  const removePhotoBtn = document.getElementById('removePhotoBtn');

  // Password strength meter elements
  const meterFill = document.getElementById('meterFill');
  const meterText = document.getElementById('meterText');

  // 1. Password Visibility Toggle
  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
      toggleIcon.classList.toggle('fa-eye', !isPassword);
      toggleIcon.classList.toggle('fa-eye-slash', isPassword);
    });
  }

  // 2. Real-Time Password Strength Checker
  passwordInput.addEventListener('input', function () {
    const val = passwordInput.value;
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    if (val.length === 0) {
      meterFill.style.width = '0%';
      meterText.textContent = 'Strength: None';
      meterFill.style.backgroundColor = '#e2e8f0';
    } else if (score <= 1) {
      meterFill.style.width = '25%';
      meterFill.style.backgroundColor = '#ef4444';
      meterText.textContent = 'Strength: Weak';
    } else if (score === 2) {
      meterFill.style.width = '50%';
      meterFill.style.backgroundColor = '#f59e0b';
      meterText.textContent = 'Strength: Fair';
    } else if (score === 3) {
      meterFill.style.width = '75%';
      meterFill.style.backgroundColor = '#3b82f6';
      meterText.textContent = 'Strength: Good';
    } else {
      meterFill.style.width = '100%';
      meterFill.style.backgroundColor = '#10b981';
      meterText.textContent = 'Strength: Strong';
    }
  });

  // 3. Drag & Drop File Upload Handling
  triggerFile.addEventListener('click', () => imageInput.click());
  dropZone.querySelector('.avatar-ring-drop').addEventListener('click', () => imageInput.click());

  ['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      dropZone.classList.add('dragover');
    });
  });

  ['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      dropZone.classList.remove('dragover');
    });
  });

  dropZone.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    if (files.length > 0) {
      imageInput.files = files;
      setAvatar(files[0]);
    }
  });

  imageInput.addEventListener('change', function () {
    if (this.files.length > 0) {
      setAvatar(this.files[0]);
    }
  });

  function setAvatar(file) {
    if (file && file.type.startsWith('image/')) {
      imagePreview.src = URL.createObjectURL(file);
      removePhotoBtn.classList.remove('d-none');
    }
  }

  // Remove Photo Event
  removePhotoBtn.addEventListener('click', function () {
    imageInput.value = '';
    imagePreview.src = 'https://ui-avatars.com/api/?name=Add&background=e2e8f0&color=64748b';
    this.classList.add('d-none');
  });

  // 4. Form Validation Check
  if (form) {
    form.addEventListener('submit', function (event) {
      let isMatch = true;
      if (passwordInput.value !== confirmPasswordInput.value) {
        confirmPasswordInput.setCustomValidity('Mismatch');
        confirmPasswordInput.classList.add('is-invalid');
        isMatch = false;
      } else {
        confirmPasswordInput.setCustomValidity('');
        confirmPasswordInput.classList.remove('is-invalid');
      }

      if (!form.checkValidity() || !isMatch) {
        event.preventDefault();
        event.stopPropagation();
      }

      form.classList.add('was-validated');
    });
  }
});