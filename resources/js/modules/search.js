import axios from 'axios';
import _ from 'lodash';

export default function initSearch() {
  const searchInput = document.querySelector('.search-input');
  const suggestionsBox = document.querySelector('.search-suggestions');

  if (searchInput && suggestionsBox) {
    searchInput.addEventListener(
      'input',
      _.debounce(async e => {
        const query = e.target.value;
        if (query.length > 2) {
          try {
            const response = await axios.get('/api/vehicles/search', {
              params: { term: query }
            });
            renderSuggestions(response.data.data, suggestionsBox);
          } catch (error) {
            console.error('Search error:', error);
          }
        } else {
          suggestionsBox.innerHTML = '';
          suggestionsBox.classList.add('d-none');
        }
      }, 300)
    );

    // Close suggestions on outside click
    document.addEventListener('click', e => {
      if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
        suggestionsBox.classList.add('d-none');
      }
    });
  }
}

function renderSuggestions(vehicles, container) {
  if (vehicles.length === 0) {
    container.innerHTML = '<div class="p-3 text-center text-muted">No vehicles found</div>';
  } else {
    container.innerHTML = vehicles
      .map(
        v => `
      <a href="/vehicles/${v.id}" class="d-flex align-items-center p-3 text-decoration-none border-bottom hover-bg-light">
        <div class="flex-grow-1">
          <div class="fw-bold text-dark">${v.brand?.name || ''} ${v.model?.name || ''}</div>
          <small class="text-muted">${v.location || 'Location not set'}</small>
        </div>
        <div class="text-primary fw-bold">₹${v.daily_rate}</div>
      </a>
    `
      )
      .join('');
  }
  container.classList.remove('d-none');
  container.style.display = 'block';
}
