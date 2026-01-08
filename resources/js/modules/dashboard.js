import Chart from 'chart.js/auto';

export default function initDashboard() {
  const earningsCtx = document.getElementById('earningsChart');
  if (earningsCtx) {
    renderEarningsChart(earningsCtx);
  }

  const bookingCtx = document.getElementById('bookingsChart');
  if (bookingCtx) {
    renderBookingsChart(bookingCtx);
  }
}

function renderEarningsChart(ctx) {
  const data = JSON.parse(ctx.dataset.values || '[0,0,0,0,0,0]');
  const labels = JSON.parse(ctx.dataset.labels || '["Jan", "Feb", "Mar", "Apr", "May", "Jun"]');

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Earnings (₹)',
          data: data,
          borderColor: '#696cff',
          backgroundColor: 'rgba(105, 108, 255, 0.1)',
          fill: true,
          tension: 0.4
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
}

function renderBookingsChart(ctx) {
  const data = JSON.parse(ctx.dataset.values || '[0,0,0,0,0]');
  const labels = JSON.parse(ctx.dataset.labels || '["Car", "SUV", "Bike", "Truck", "Other"]');

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [
        {
          data: data,
          backgroundColor: ['#696cff', '#71dd37', '#ff3e1d', '#ffab00', '#03c3ec']
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
}
