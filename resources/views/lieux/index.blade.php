<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Lieux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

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
        <th>Actions</th>
    </tr>
    <tbody>
    @forelse($lieux as $lieu)
        <tr>
            <td>{{ $lieu->nom }}</td>
            <td>{{ $lieu->latitude }}</td>
            <td>{{ $lieu->longitude }}</td>
            <td>{{ $lieu->type }}</td>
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
