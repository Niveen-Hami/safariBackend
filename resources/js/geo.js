export function locate() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) return reject(new Error('unsupported'));

        navigator.geolocation.getCurrentPosition(
            ({ coords }) => resolve({ lat: coords.latitude, lng: coords.longitude }),
            reject,
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 300000 },
        );
    });
}

export function kilometres(a, b) {
    const rad = Math.PI / 180;
    const h = Math.sin(((b.lat - a.lat) * rad) / 2) ** 2
        + Math.cos(a.lat * rad) * Math.cos(b.lat * rad) * Math.sin(((b.lng - a.lng) * rad) / 2) ** 2;

    return 12742 * Math.asin(Math.sqrt(h));
}

export const round = (km) => (km < 10 ? km.toFixed(1) : String(Math.round(km)));
