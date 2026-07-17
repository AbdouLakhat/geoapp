<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Type</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1 class="mb-4">Ajouter un nouveau type</h1>

<form action="{{ route('type.store') }}" method="POST" enctype="multipart/form-data" style="max-width: 500px">
    @csrf
    <div class="mb-3">
        <label for="type" class="form-label">Libelle :</label>
        <input type="text" name="libelle" id="nom" class="form-control @error('libelle') is-invalid @enderror" value="{{ old('libelle') }}">
        @error('libelle')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

<br>
    <label for="image" class="form-label">Image :</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image') }}">
    @error('image')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="{{ route('type.index') }}" class="btn btn-secondary">Retour</a>
</form>

</body>
</html>
