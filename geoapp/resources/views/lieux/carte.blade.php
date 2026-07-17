<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte des Lieux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 600px; width: 100%; }
    </style>
</head>
<body class="container mt-4">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('lieux.index') }}">Liste des lieux</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('lieux.carte') }}">Carte des lieux</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('type.index') }}">Liste des types lieux</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3 mt-3">
    <h1>Carte des Lieux</h1>
    <a href="{{ route('lieux.create') }}" class="btn btn-success">+ Ajouter un lieu</a>
</div>

<p>Cliquez sur la carte pour ajouter un nouveau lieu à cet endroit précis.</p>

<div class="mb-3">
    <label for="filtre-type" class="form-label">Filtrer par type :</label>
    <select id="filtre-type" class="form-select" style="max-width: 300px;">
        <option value="">-- Tous les types --</option>
    </select>
</div>
<div class="mb-3">
    <button id="btn-recherche-proximite" type="button" class="btn btn-outline-primary">
        🔍 Rechercher à proximité
    </button>
    <span id="statut-recherche" class="ms-2 text-muted"></span>
</div>

<div id="resultats-proximite" class="mb-3"></div>
<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Les lieux existants, injectés directement par Laravel (pas de fetch nécessaire)
    const lieux = @json($lieux);

    // Tous les types disponibles, pour remplir le filtre même sans lieu associé
    const typesDisponibles = @json($types);

    // URL du formulaire de création (on y ajoutera lat/lng en paramètres)
    const urlCreate = "{{ route('lieux.create') }}";

</script>
<script src="{{ asset('js/carte.js') }}"></script>

</body>
</html>
