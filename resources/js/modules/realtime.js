import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

export default function initRealtime() {
  if (!import.meta.env.VITE_PUSHER_APP_KEY) return;

  window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    forceTLS: true
  });

  // Attach showToast to window for ease of use across modules
  window.showToast = showToast;

  // Example listener for authenticated users
  const userId = document.querySelector('meta[name="user-id"]')?.content;

  if (userId) {
    window.Echo.private(`App.Models.User.${userId}`).notification(notification => {
      showToast(notification.title || 'New Notification', notification.message);
    });
  }
}

function showToast(title, message) {
  const toastContainer = document.getElementById('toast-container');
  if (!toastContainer) {
    // Create container if not exists
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '1080';
    document.body.appendChild(container);
  }

  const toastId = 'toast-' + Date.now();
  const toastHtml = `
    <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <i class="bx bx-bell me-2 text-primary"></i>
        <strong class="me-auto">${title}</strong>
        <small>Just now</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body">
        ${message}
      </div>
    </div>
  `;

  document.getElementById('toast-container').insertAdjacentHTML('beforeend', toastHtml);

  const toastElement = document.getElementById(toastId);
  const toast = new bootstrap.Toast(toastElement);
  toast.show();

  toastElement.addEventListener('hidden.bs.toast', () => {
    toastElement.remove();
  });
}
