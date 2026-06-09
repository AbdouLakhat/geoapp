<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class ArticleController extends Controller

{
    public function search(Request $request)
    {
        $search = $request->input('query');


        $articles = ArticleController::where('title', 'LIKE', "%{$search}%")
            ->orWhere('body', 'LIKE', "%{$search}%")
            ->paginate(10);

        return view('search_result', compact('articles', 'search'));
    }


}
