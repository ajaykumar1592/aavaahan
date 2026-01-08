import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import axios from 'axios';

export default function initMap() {
  const mapContainer = document.getElementById('map');

  if (mapContainer) {
    const map = L.map('map').setView([12.9716, 77.5946], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const vehiclesData = mapContainer.dataset.vehicles;

    if (vehiclesData) {
      renderMarkers(JSON.parse(vehiclesData), map);
    } else {
      // Fetch nearby vehicles if no data passed via blade
      fetchNearbyVehicles(map);
    }
  }
}

async function fetchNearbyVehicles(map) {
  try {
    const response = await axios.get('/api/vehicles');
    renderMarkers(response.data.data, map);
  } catch (error) {
    console.error('Error fetching vehicles for map:', error);
  }
}

function renderMarkers(vehicles, map) {
  vehicles.forEach(vehicle => {
    if (vehicle.latitude && vehicle.longitude) {
      L.marker([vehicle.latitude, vehicle.longitude]).addTo(map).bindPopup(`
          <div class="popup-content">
            <h6 class="mb-1">${vehicle.brand.name} ${vehicle.model.name}</h6>
            <p class="mb-1 text-primary fw-bold">₹${vehicle.daily_rate}/day</p>
            <a href="/vehicles/${vehicle.id}" class="btn btn-sm btn-outline-primary py-0 px-2">View Details</a>
          </div>
        `);
    }
  });
}
