<x-forum.layouts.app>
  <h2 class="text-xl font-semibold mb-4">Nueva pregunta</h2>

  @if ($errors->any())
    <div class="mb-3 rounded bg-red-50 px-3 py-2 text-red-700">
      Corrige los errores del formulario.
    </div>
  @endif

  <form method="POST" action="{{ route('questions.store') }}" class="space-y-4 max-w-2xl">
    @csrf

    <label class="block">
      <span class="block text-sm font-medium">Título</span>
      <input name="title" value="{{ old('title') }}" required class="mt-1 w-full rounded border p-2">
      @error('title') <small class="text-red-600">{{ $message }}</small> @enderror
    </label>

    <label class="block">
      <span class="block text-sm font-medium">Categoría</span>
      <select name="category_id" required class="mt-1 w-full rounded border p-2">
        @php($cats = \App\Models\Category::orderBy('name')->get())
        @forelse($cats as $c)
          <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>
        @empty
          <option value="">No hay categorías</option>
        @endforelse
      </select>
      @error('category_id') <small class="text-red-600">{{ $message }}</small> @enderror
    </label>

    <label class="block">
      <span class="block text-sm font-medium">Contenido</span>
      <textarea name="content" rows="6" required class="mt-1 w-full rounded border p-2">{{ old('content') }}</textarea>
      @error('content') <small class="text-red-600">{{ $message }}</small> @enderror
    </label>

    <div class="flex gap-3">
      <button class="rounded bg-indigo-600 px-5 py-2.5 text-white hover:bg-indigo-500">Publicar</button>
      <a href="{{ route('home') }}" class="px-4 py-2 border rounded">Cancelar</a>
    </div>
  </form>
</x-forum.layouts.app>
