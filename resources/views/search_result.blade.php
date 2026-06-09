
<h1>Résultats pour : "{{ $search }}"</h1>

@if($articles->isEmpty())
    <p>Aucun type ne correspond à votre recherche.</p>
@else
    <ul>
        @foreach($articles as $article)
            <li>{{ $article->title }}</li>
        @endforeach
    </ul>

    <!-- Liens de pagination -->
    {{ $articles->links() }}
@endif
