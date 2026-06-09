<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Lieu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1 class="mb-4">Modifier le lieu : {{ $lieu->nom }}</h1>

<form action="{{ route('lieux.update', $lieu->id) }}" method="POST" style="max-width: 500px" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" name="nom" id="nom" class="form-control" value="{{ $lieu->nom }}" required>
    </div>

    <div class="mb-3">
        <label for="latitude" class="form-label">Latitude :</label>
        <input type="number" step="any" name="latitude" id="latitude" class="form-control" value="{{ $lieu->latitude }}" required>
    </div>

    <div class="mb-3">
        <label for="longitude" class="form-label">Longitude :</label>
        <input type="number" step="any" name="longitude" id="longitude" class="form-control" value="{{ $lieu->longitude }}" required>
    </div>

    <div class="mb-3">
        <label for="type" class="form-label">Type :</label>
        <select class="form-control @error('type') is-invalid @enderror" name="type" id="type">
            <option value="">-- Sélectionner un type --</option>
            @php $type = App\Models\Type::all(); @endphp
            @foreach ($type as $t)
                <option value="{{ $t->id }}" {{ old('type') == $t->id ? 'selected' : '' }}>
                    {{ $t->libelle }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Image :</label>
        <input type="file" name="image" class="form-control" value="{{ $t->image }}" >
    </div>

    <button type="submit" class="btn btn-warning">Mettre à jour</button>
    <a href="{{ route('lieux.index') }}" class="btn btn-secondary">Retour</a>
</form>

</body>
</html>
