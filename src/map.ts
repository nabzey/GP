// Déclaration pour Leaflet (chargé via CDN)
declare var L: any;

// Déclaration des types
interface Point {
    lat: number;
    lng: number;
}

interface Trajet {
    depart: Point;
    arrivee: Point;
}

interface Cargaison {
    id: string;
    etat_global: string;
    trajet?: Trajet;
}

const departIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [32, 32],
    iconAnchor: [16, 32],
    popupAnchor: [0, -32]
});

const arriveeIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [32, 32],
    iconAnchor: [16, 32],
    popupAnchor: [0, -32],
    className: 'arrivee-icon'
});

const map = L.map('map').setView([14.6937, -17.4441], 6);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

const groupMarkers = L.featureGroup().addTo(map);

async function loadCargaisons(): Promise<void> {
    try {
        const response = await fetch('http://localhost:3001/cargaisons');
        const cargaisons: any[] = await response.json();
        let hasMarkers = false;
        cargaisons.forEach(cargaison => {
            const depart = cargaison.lieu_depart?.coordonnees;
            const arrivee = cargaison.lieu_arriver?.coordonnees;
            if (depart && arrivee) {
                hasMarkers = true;
                L.marker([depart.latitude, depart.longitude], { icon: departIcon })
                    .bindPopup(`
                        <b>Départ</b><br>
                        Cargaison: ${cargaison.numero || cargaison.id}<br>
                        Status: ${cargaison.etatGlobal || cargaison.etat_global}
                    `)
                    .addTo(groupMarkers);
                L.marker([arrivee.latitude, arrivee.longitude], { icon: arriveeIcon })
                    .bindPopup(`
                        <b>Arrivée</b><br>
                        Cargaison: ${cargaison.numero || cargaison.id}<br>
                        Status: ${cargaison.etatGlobal || cargaison.etat_global}
                    `)
                    .addTo(groupMarkers);
                L.polyline([
                    [depart.latitude, depart.longitude],
                    [arrivee.latitude, arrivee.longitude]
                ], {
                    color: (cargaison.etatGlobal || cargaison.etat_global) === 'en_cours' ? 'blue' : 'gray',
                    weight: 3,
                    dashArray: (cargaison.etatGlobal || cargaison.etat_global) === 'en_cours' ? '5, 5' : undefined
                }).addTo(groupMarkers);
                // Localisation précise pour les cargaisons routières
                if ((cargaison.typeCargaison || cargaison.type)?.toLowerCase() === 'routiere') {
                    // Exemple : position intermédiaire à mi-chemin
                    const lat = (depart.latitude + arrivee.latitude) / 2;
                    const lng = (depart.longitude + arrivee.longitude) / 2;
                    L.marker([lat, lng], {
                        icon: L.icon({
                            iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
                            iconSize: [32, 32],
                            iconAnchor: [16, 32],
                            popupAnchor: [0, -32],
                            className: 'routiere-position'
                        })
                    }).bindPopup(`
                        <b>Localisation estimée</b><br>
                        Cargaison routière: ${cargaison.numero || cargaison.id}
                    `).addTo(groupMarkers);
                }
            }
        });
        if (hasMarkers) {
            map.fitBounds(groupMarkers.getBounds());
        }
    } catch (error) {
        console.error('Erreur lors du chargement des cargaisons:', error);
    }
}

loadCargaisons();
