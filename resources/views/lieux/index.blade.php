<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Lieux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <a class="nav-link active" aria-current="page" href={{route('lieux.index')}}>Liste des lieux</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href={{route('type.index')}}>Liste des types  lieux</a>
                </li>
            </ul>
        </div>
        <!-- Authentication -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-dropdown-link :href="route('logout')"
                             onclick="event.preventDefault();
                                                this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-dropdown-link>
        </form>
    </div>
</nav>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des Lieux</h1>
    <a href="{{ route('lieux.create') }}" class="btn btn-success">+ Ajouter un lieu</a>
</div>
@if (session('success'))
    {{session('success')}}
@endif
@if (session('error'))
    {{session('error')}}
@endif
<table class="table table-striped table-hover">

    <tr>
        <th>Nom</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Type</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>
    <tbody>
    @forelse($lieux as $lieu)
        <tr>
            <td>{{ $lieu->nom }}</td>
            <td>{{ $lieu->latitude }}</td>
            <td>{{ $lieu->longitude }}</td>
            <td>{{ $lieu->type->libelle}}</td>
            <td>
                <img src="{{ asset('storage/' . $lieu->image) }}" alt="{{ $lieu->libelle }}" style="width: 60px; height: 60px; object-fit: cover;" class="img-thumbnail">
            </td>
            <td>
                {{-- Modifier --}}
                <a href="{{ route('lieux.edit', $lieu->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                {{-- Supprimer : doit être un formulaire DELETE --}}
                <form action="{{ route('lieux.destroy', $lieu->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Supprimer ce lieu ?')">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">Aucun lieu trouvé.</td>
        </tr>
    @endforelse
    </tbody>

</table>
{{ $lieux->links() }}

</body>
</html>
