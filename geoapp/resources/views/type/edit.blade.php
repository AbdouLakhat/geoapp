<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Type</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1 class="mb-4">Modifier le type lieu : {{$t->libelle}}</h1>

<form action="{{ route('type.update', $t->id) }}" method="POST" style="max-width: 500px" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="libelle" class="form-label">Libelle: </label>
        <input type="text" name="libelle" id="libelle" class="form-control" value="{{ $t->libelle }}">
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Image :</label>
        <input type="file" name="image" class="form-control" value="{{ $t->image }}">
    </div>
    <button type="submit" class="btn btn-warning">Mettre à jour</button>
    <a href="{{ route('type.index') }}" class="btn btn-secondary">Retour</a>
</form>

</body>
</html>
