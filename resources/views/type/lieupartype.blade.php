<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lieux du type</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('lieux.index') }}">Liste des lieux</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('type.index') }}">Liste des types lieux</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Lieux du type : <strong>{{ $type->libelle }}</strong></h1>
    <a href="{{ route('type.index') }}" class="btn btn-secondary">← Retour</a>
</div>

<table class="table table-striped table-hover">
    <thead>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Latitude</th>
        <th>Longitude</th>
    </tr>
    </thead>
    <tbody>
    @forelse($lieux as $lieu)
    <tr>
        <td>{{ $lieu->id }}</td>
        <td>{{ $lieu->nom }}</td>
        <td>{{ $lieu->latitude }}</td>
        <td>{{ $lieu->longitude }}</td>
    </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center">Aucun lieu pour ce type.</td>
        </tr>
    @endforelse
    </tbody>
</table>

</body>
</html>
