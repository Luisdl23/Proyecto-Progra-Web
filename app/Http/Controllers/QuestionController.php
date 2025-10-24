<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // Detalle
    public function show(Question $question)
    {
        $question->load(['user','category','answers.user']);
        return view('questions.show', compact('question'));
    }

    // Crear
    public function create()
    {
        return view('questions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'content'     => ['required','string'],
            'category_id' => ['required','exists:categories,id'],
        ]);

        $question = $request->user()->questions()->create($data);

        return redirect()
            ->route('question.show', $question)
            ->with('status', '¡Pregunta creada correctamente!');
    }

    // Editar (sin authorize)
    public function edit(Question $question)
    {
        return view('questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'content'     => ['required','string'],
            'category_id' => ['required','exists:categories,id'],
        ]);

        $question->update($data);

        return redirect()
            ->route('question.show', $question)
            ->with('status', '¡Pregunta actualizada!');
    }

    // Eliminar (sin authorize)
    public function destroy(Question $question)
    {
        $question->delete();
        return redirect('/')->with('status', 'Pregunta eliminada');
    }
}
