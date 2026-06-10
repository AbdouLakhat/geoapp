<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des types</title>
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
                    <a class="nav-link active" aria-current="page" href= {{route('lieux.index')}}>Liste des lieux</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href= {{route('type.index')}}>Liste des types  lieux</a>
                </li>
            </ul>
            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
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
    <h1>Liste des Types</h1>
    <a href="{{ route('type.create') }}" class="btn btn-success">+ Ajouter un type</a>
</div>
@if (session('success'))
    <div class="error">{{session('success')}}</div>
@endif

@if (session('error'))
    <div class="error">{{session('error')}}</div>
@endif
<table class="table table-striped table-hover">

    <tr>
        <th>ID</th>
        <th>Libelle</th>
        <th>image</th>
        <th>Actions</th>

    </tr>
    <tbody>
    @forelse($type as $t)
        <tr>

            <td>{{ $t->id}}</td>
            <td>{{ $t->libelle}}</td>
            <td>
                <img src="{{ asset('storage/' . $t->image) }}" alt="{{ $t->libelle }}" style="width: 60px; height: 60px; object-fit: cover;" class="img-thumbnail">
            </td>
            <td>
                <a href="{{ route('type.lieupartype', $t->id) }}" class="btn btn-info btn">Lieux</a>
                {{-- Modifier --}}
                <a href="{{ route('type.edit', $t->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                <form action="{{ route('type.destroy', $t->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Supprimer ce type de lieu ?')">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">Aucun type de lieu trouvé.</td>
        </tr>
    @endforelse
    </tbody>

</table>
{{ $type->links() }}

</body>
</html>
