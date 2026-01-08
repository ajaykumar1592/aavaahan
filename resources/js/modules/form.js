import axios from 'axios';

export default function initForms() {
  const forms = document.querySelectorAll('.needs-validation');

  Array.from(forms).forEach(form => {
    form.addEventListener(
      'submit',
      async event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        } else if (form.classList.contains('ajax-form')) {
          event.preventDefault();
          await handleAjaxSubmit(form);
        }

        form.classList.add('was-validated');
      },
      false
    );
  });

  // Auto-save draft logic
  const draftInputs = document.querySelectorAll('.auto-save');
  draftInputs.forEach(input => {
    const key = `draft_${window.location.pathname}_${input.name}`;

    input.addEventListener('input', e => {
      localStorage.setItem(key, e.target.value);
    });

    // Restore
    const saved = localStorage.getItem(key);
    if (saved) input.value = saved;
  });
}

async function handleAjaxSubmit(form) {
  const submitBtn = form.querySelector('[type="submit"]');
  const originalBtnText = submitBtn.innerHTML;

  try {
    submitBtn.disabled = true;
    submitBtn.innerHTML =
      '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';

    const formData = new FormData(form);
    const response = await axios({
      method: form.method,
      url: form.action,
      data: formData,
      headers: { 'Content-Type': 'multipart/form-data' }
    });

    if (response.data.redirect) {
      window.location.href = response.data.redirect;
    } else {
      // Show success toast if showToast is global or imported
      if (window.showToast) window.showToast('Success', response.data.message || 'Action completed successfully');
    }
  } catch (error) {
    console.error('Form submission error:', error);
    const message = error.response?.data?.message || 'An error occurred during submission.';
    if (window.showToast) window.showToast('Error', message);
  } finally {
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalBtnText;
  }
}
