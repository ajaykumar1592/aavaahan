import './bootstrap';

// Import Libs
import Alpine from 'alpinejs';
import flatpickr from 'flatpickr';
import select2 from 'select2';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.flatpickr = flatpickr;
window.select2 = select2;
window.Chart = Chart;

Alpine.start();

// Modules
import initSearch from './modules/search';
import initMap from './modules/map';
import initRealtime from './modules/realtime';
import initForms from './modules/form';
import initDashboard from './modules/dashboard';

document.addEventListener('DOMContentLoaded', () => {
  initSearch();
  initMap();
  initRealtime();
  initForms();
  initDashboard();
});
