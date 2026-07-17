// Jeton CSRF pour sécuriser les requêtes POST/PUT/DELETE
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Initialisation de la carte centrée sur Dakar
const map = L.map('map').setView([14.6928, -17.4467], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(map);
// Dictionnaire icône selon le libellé du type
const icones = {
    'École':         '🏫',
    'Hôpital':       '🏥',
    'Commerce':      '🛒',
    'Restaurant':    '🍽️',
    'Mosquée':       '🕌',
    'Banque':        '🏦',
    'Pharmacie':     '💊',
    'Administration':'🏛️',
    'Parc':          '🌳',
    'Transport':     '🚌',
    'Monument':      '🗿',
    'Aéroport':      '✈️'
};

// Construit une icône Leaflet personnalisée selon le libellé du type
function iconePourType(libelle) {
    const emoji = icones[libelle] || '📍'; // icône par défaut si type inconnu
    return L.divIcon({
        html: `<div style="font-size: 28px;">${emoji}</div>`,
        className: '', // empêche Leaflet d'ajouter son style par défaut (fond blanc carré)
        iconSize: [30, 30],
        iconAnchor: [15, 30], // pointe de l'icône = bas du texte
        popupAnchor: [0, -30],
    });
}

// Stocke la correspondance id -> marker pour retrouver un marqueur facilement
const markers = {};
let tousLesLieux = []; // stocke les données brutes pour pouvoir refiltrer sans re-fetch
let modeRecherche = false; // true = le prochain clic sur la carte lance une recherche, pas une création
let markerRecherche = null; // marqueur temporaire du point cliqué pour la recherche

// Fonction utilitaire pour appeler l'API Laravel
async function apiFetch(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            ...(options.headers || {}),
        },
    });
    if (!response.ok && response.status !== 204) {
        const err = await response.json().catch(() => ({}));
        throw new Error(err.message || 'Erreur API');
    }
    return response.status === 204 ? null : response.json();
}

// Construit le contenu HTML du popup pour un lieu existant
function popupContent(lieu) {
    return `
        <b>${lieu.nom}</b><br>
        Type : ${lieu.type ? lieu.type.libelle : 'N/A'}<br>
        <small>Lat: ${lieu.latitude}, Lng: ${lieu.longitude}</small><br>
        <button onclick="editLieu(${lieu.id})">Modifier</button>
        <button onclick="deleteLieu(${lieu.id})">Supprimer</button>
    `;
}

// Charge et affiche tous les lieux existants au chargement de la page
async function chargerLieux() {
    const lieuxData = await apiFetch('/api/lieux');
    tousLesLieux = lieuxData; // on garde les données brutes en mémoire
    remplirFiltreTypes(lieuxData);
    afficherLieux(lieuxData);
}

// Affiche une liste donnée de lieux sur la carte (utilisée au chargement ET au filtrage)
function afficherLieux(liste) {
    liste.forEach((lieu) => {
        const marker = L.marker([lieu.latitude, lieu.longitude], {
            icon: iconePourType(lieu.type ? lieu.type.libelle : null),
        })
            .addTo(map)
            .bindPopup(popupContent(lieu));
        markers[lieu.id] = marker;
    });
}
// Construit dynamiquement les options du <select> à partir des types réellement présents
// Construit les options du <select> à partir de TOUS les types en base (typesDisponibles),
// même ceux qui n'ont encore aucun lieu associé
function remplirFiltreTypes() {
    const select = document.getElementById('filtre-type');
    if (!select || typeof typesDisponibles === 'undefined') return;

    typesDisponibles.forEach((type) => {
        const option = document.createElement('option');
        option.value = type.libelle;
        option.textContent = `${icones[type.libelle] || '📍'} ${type.libelle}`;
        select.appendChild(option);
    });
}
// Retire tous les marqueurs actuellement affichés sur la carte
function viderMarkers() {
    Object.values(markers).forEach((marker) => map.removeLayer(marker));
    for (const id in markers) delete markers[id];
}
// Filtre l'affichage des lieux selon le type sélectionné (chaîne vide = tous)
function filtrerLieux(typeLibelle) {
    viderMarkers();
    const liste = typeLibelle
        ? tousLesLieux.filter((lieu) => lieu.type && lieu.type.libelle === typeLibelle)
        : tousLesLieux;
    remplirFiltreTypes();
}
// Lance la recherche des 5 lieux les plus proches d'un point cliqué
async function rechercherProximite(lat, lng) {
    // Retire l'ancien marqueur de recherche s'il existait déjà
    if (markerRecherche) {
        map.removeLayer(markerRecherche);
    }

    // Place un marqueur temporaire (icône différente) au point cliqué
    markerRecherche = L.marker([lat, lng], {
        icon: L.divIcon({
            html: '<div style="font-size: 28px;">🎯</div>',
            className: '',
            iconSize: [30, 30],
            iconAnchor: [15, 30],
        }),
    }).addTo(map).bindPopup('Point de recherche').openPopup();

    document.getElementById('statut-recherche').textContent = 'Recherche en cours...';

    try {
        const url = `/api/lieux/proximite?latitude=${lat}&longitude=${lng}`;
        const resultats = await apiFetch(url);

        afficherResultatsProximite(resultats);
    } catch (e) {
        document.getElementById('statut-recherche').textContent = '';
        alert('Erreur lors de la recherche : ' + e.message);
    }

    // Désactive le mode recherche : le prochain clic redevient normal
    modeRecherche = false;
    document.getElementById('btn-recherche-proximite').classList.remove('active');
}
// Affiche les résultats de la recherche : liste textuelle + surbrillance sur la carte
function afficherResultatsProximite(resultats) {
    document.getElementById('statut-recherche').textContent = '';

    // --- Liste textuelle ---
    const zoneResultats = document.getElementById('resultats-proximite');

    if (resultats.length === 0) {
        zoneResultats.innerHTML = '<p class="text-muted">Aucun lieu trouvé.</p>';
        return;
    }

    let html = '<h5>5 lieux les plus proches :</h5><ol class="list-group list-group-numbered">';
    resultats.forEach((lieu) => {
        const distance = lieu.distance_km.toFixed(2);
        const emoji = icones[lieu.type ? lieu.type.libelle : null] || '📍';
        html += `<li class="list-group-item d-flex justify-content-between align-items-center">
            ${emoji} ${lieu.nom}
            <span class="badge bg-primary rounded-pill">${distance} km</span>
        </li>`;
    });
    html += '</ol>';
    zoneResultats.innerHTML = html;

    // --- Surbrillance sur la carte ---
    tousLesLieux.forEach((lieu) => {
        if (markers[lieu.id]) {
            markers[lieu.id].setIcon(iconePourType(lieu.type ? lieu.type.libelle : null));
        }
    });

    resultats.forEach((lieu) => {
        if (markers[lieu.id]) {
            markers[lieu.id].setIcon(iconeSurbrillance(lieu.type ? lieu.type.libelle : null));
        }
    });
}

// Icône agrandie avec un halo, pour signaler qu'un lieu fait partie des résultats de recherche
function iconeSurbrillance(libelle) {
    const emoji = icones[libelle] || '📍';
    return L.divIcon({
        html: `<div style="font-size: 34px; filter: drop-shadow(0 0 6px #ffc107);">${emoji}</div>`,
        className: '',
        iconSize: [36, 36],
        iconAnchor: [18, 36],
        popupAnchor: [0, -36],
    });
}

// ÉVÉNEMENT CLÉ : capture des coordonnées lors d'un clic sur la carte
map.on('click', function (e) {
    const { lat, lng } = e.latlng; // Leaflet fournit directement latitude/longitude
    // Si le mode recherche est actif, ce clic sert à chercher les lieux proches,
    // pas à ouvrir le formulaire de création
    if (modeRecherche) {
        rechercherProximite(lat, lng);
        return; // on arrête ici : pas d'ouverture du formulaire de création
    }

    const formHtml = `
        <form id="form-nouveau-point">
            <label>Nom :<br>
                <input type="text" id="input-nom" required>
            </label><br><br>
            <label>Type ID :<br>
                <input type="number" id="input-type-id" required min="1">
            </label><br><br>
            <button type="submit">Enregistrer</button>
        </form>
    `;

    L.popup()
        .setLatLng(e.latlng)
        .setContent(formHtml)
        .openOn(map);

    // On attend que le popup soit bien dans le DOM avant d'attacher l'événement
    setTimeout(() => {
        const form = document.getElementById('form-nouveau-point');
        if (!form) return;

        form.addEventListener('submit', function (event) {
            event.preventDefault(); // empêche le rechargement de la page

            const nom = document.getElementById('input-nom').value;
            const type_id = document.getElementById('input-type-id').value;

            if (!nom) return;

            creerLieu({
                nom,
                type_id: type_id ? parseInt(type_id) : null,
                latitude: lat,
                longitude: lng,
            });

            map.closePopup();
        });
    }, 0);
});

// Envoi du nouveau lieu à l'API et ajout du marqueur sur la carte
async function creerLieu(data) {
    try {
        const lieu = await apiFetch('/api/lieux', {
            method: 'POST',
            body: JSON.stringify(data),
        });
        const marker = L.marker([lieu.latitude, lieu.longitude], {
            icon: iconePourType(lieu.type ? lieu.type.libelle : null),
        })
            .addTo(map)
            .bindPopup(popupContent(lieu))
            .openPopup();
        markers[lieu.id] = marker;
        tousLesLieux.push(lieu);
    } catch (e) {
        alert('Erreur lors de la création : ' + e.message);
    }
}

// Modification d'un lieu existant
window.editLieu = async function (id) {
    const nouveauNom = prompt('Nouveau nom :');
    if (!nouveauNom) return;

    try {
        const lieu = await apiFetch(`/api/lieux/${id}`, {
            method: 'PUT',
            body: JSON.stringify({ nom: nouveauNom }),
        });
        markers[id].setPopupContent(popupContent(lieu));
    } catch (e) {
        alert('Erreur lors de la modification : ' + e.message);
    }
};

// Suppression d'un lieu
window.deleteLieu = async function (id) {
    if (!confirm('Confirmer la suppression de ce lieu ?')) return;

    try {
        await apiFetch(`/api/lieux/${id}`, { method: 'DELETE' });
        map.removeLayer(markers[id]);
        delete markers[id];
        tousLesLieux = tousLesLieux.filter((l) => l.id !== id);
    } catch (e) {
        alert('Erreur lors de la suppression : ' + e.message);
    }
};

// Écoute le changement de sélection du filtre
document.getElementById('filtre-type').addEventListener('change', function () {
    filtrerLieux(this.value);
});
// Active le mode recherche par proximité : le prochain clic sur la carte
// lancera une recherche au lieu d'ouvrir le formulaire de création
document.getElementById('btn-recherche-proximite').addEventListener('click', function () {
    modeRecherche = true;
    document.getElementById('statut-recherche').textContent = 'Cliquez sur la carte pour rechercher les lieux les plus proches...';
    this.classList.add('active');
});
// Lancement
chargerLieux();
