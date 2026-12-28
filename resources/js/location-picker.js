import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import '../css/location-picker.css';

const HOME = [36.2, 44.4];

document.addEventListener('alpine:init', () => {
    window.Alpine.data('locationPicker', ({ latitude, longitude, tiles }) => ({
        latitude,
        longitude,
        busy: false,
        failed: false,
        map: null,

        init() {
            // Alpine must not wrap Leaflet objects in proxies, hence the closures.
            const map = L.map(this.$refs.map).setView(this.point() ?? HOME, this.point() ? 13 : 7);
            const pin = L.marker(this.point() ?? HOME, {
                draggable: true,
                opacity: this.point() ? 1 : 0,
                icon: L.divIcon({ className: '', html: '<div class="picker-pin"></div>', iconSize: [22, 22], iconAnchor: [11, 11] }),
            }).addTo(map);

            map.attributionControl.setPrefix(false);
            L.tileLayer(tiles, { maxZoom: 18, attribution: '&copy; OpenStreetMap' }).addTo(map);

            map.on('click', ({ latlng }) => this.set(latlng.lat, latlng.lng));
            pin.on('dragend', () => this.set(pin.getLatLng().lat, pin.getLatLng().lng));

            const follow = () => {
                const point = this.point();
                pin.setOpacity(point ? 1 : 0);
                if (!point) return;
                pin.setLatLng(point);
                if (!map.getBounds().contains(point)) map.setView(point, 13);
            };

            this.$watch('latitude', follow);
            this.$watch('longitude', follow);

            // The map starts inside a closed tab with no size, so centre it again once it shows.
            let shown = false;
            new ResizeObserver(([{ contentRect }]) => {
                map.invalidateSize();
                if (!shown && contentRect.width > 0) {
                    shown = true;
                    if (this.point()) map.setView(this.point(), 13);
                }
            }).observe(this.$refs.map);
        },

        point() {
            const lat = parseFloat(this.latitude);
            const lng = parseFloat(this.longitude);

            return Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180 ? [lat, lng] : null;
        },

        set(lat, lng) {
            this.latitude = Number(lat.toFixed(6));
            this.longitude = Number(lng.toFixed(6));
        },

        useMyLocation() {
            this.busy = true;
            this.failed = false;
            navigator.geolocation.getCurrentPosition(
                ({ coords }) => {
                    this.set(coords.latitude, coords.longitude);
                    this.busy = false;
                },
                () => {
                    this.failed = true;
                    this.busy = false;
                },
                { enableHighAccuracy: true, timeout: 15000 },
            );
        },
    }));
});
