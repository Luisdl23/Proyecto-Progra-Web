<?php

namespace App\Http\Controllers;

use App\Models\Question;

class PageController extends Controller
{
    public function index()
    {
        // Trae siempre una COLLECTION (nunca null)
        $questions = Question::with(['user','category'])
            ->latest()
            ->get();

        // OJO con mayúsculas: carpeta "Pages" y archivo "home.blade.php"
        return view('Pages.home', compact('questions'));
    }
}
