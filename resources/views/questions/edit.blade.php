<x-forum.layouts.app>
  <h2 class="text-xl font-semibold mb-4">Editar pregunta</h2>

  @if ($errors->any())
    <div class="mb-3 rounded bg-red-50 px-3 py-2 text-red-700">
      Corrige los errores del formulario.
    </div>
  @endif

  <form method="POST" action="{{ route('questions.update', $question) }}" class="space-y-4 max-w-2xl">
    @csrf
    @method('PUT')

    <label class="block">
      <span class="block text-sm font-medium">Título</span>
      <input name="title" value="{{ old('title', $question->title) }}" required class="mt-1 w-full rounded border p-2">
      @error('title') <small class="text-red-600">{{ $message }}</small> @enderror
    </label>

    <label class="block">
      <span class="block text-sm font-medium">Categoría</span>
      <select name="category_id" required class="mt-1 w-full rounded border p-2">
        @foreach(\App\Models\Category::orderBy('name')->get() as $c)
          <option value="{{ $c->id }}" @selected(old('category_id', $question->category_id) == $c->id)>
            {{ $c->name }}
          </option>
        @endforeach
      </select>
      @error('category_id') <small class="text-red-600">{{ $message }}</small> @enderror
    </label>

    <label class="block">
      <span class="block text-sm font-medium">Contenido</span>
      <textarea name="content" rows="6" required class="mt-1 w-full rounded border p-2">{{ old('content', $question->content) }}</textarea>
      @error('content') <small class="text-red-600">{{ $message }}</small> @enderror
    </label>

    <div class="flex gap-3">
      <button class="rounded bg-indigo-600 px-5 py-2.5 text-white hover:bg-indigo-500">Guardar cambios</button>
      <a href="{{ route('question.show', $question) }}" class="px-4 py-2 border rounded">Cancelar</a>
    </div>
  </form>
</x-forum.layouts.app>
