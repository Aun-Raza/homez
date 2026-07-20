class GoogleMap {
  constructor() {
    this.maps = Array.from(document.querySelectorAll('.acf-map'));
    if (!this.maps.length) return;
    this.init();
  }

  init() {
    this.maps.forEach((mapEl) => this.renderMap(mapEl));
  }

  renderMap(mapEl) {
    const markers = Array.from(mapEl.querySelectorAll('.marker'));
    const map = new google.maps.Map(mapEl, {
      zoom: 16,
      center: { lat: 0, lng: 0 },
      scrollwheel: false,
      styles: [
        // Optional — clean map style
        { featureType: 'poi', stylers: [{ visibility: 'off' }] },
      ],
    });

    const bounds = new google.maps.LatLngBounds();

    markers.forEach((markerEl) => {
      const lat = parseFloat(markerEl.dataset.lat);
      const lng = parseFloat(markerEl.dataset.lng);
      const latLng = new google.maps.LatLng(lat, lng);
      const content = markerEl.innerHTML;

      const marker = new google.maps.Marker({
        position: latLng,
        map: map,
      });

      // Info window on click
      const infoWindow = new google.maps.InfoWindow({ content });
      marker.addListener('click', () => infoWindow.open(map, marker));

      bounds.extend(latLng);
    });

    // Center map on markers
    if (markers.length === 1) {
      map.setCenter(bounds.getCenter());
      map.setZoom(15);
    } else {
      map.fitBounds(bounds);
    }
  }
}

export default GoogleMap;
