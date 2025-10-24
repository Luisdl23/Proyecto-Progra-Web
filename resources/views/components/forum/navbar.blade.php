<nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
  {{-- Izquierda: logo --}}
  <a href="{{ route('home') }}" class="flex items-center gap-2">
    <x-forum.logo class="h-6" />
  </a>

  {{-- Centro: enlaces principales --}}
  <div class="hidden sm:flex items-center gap-6">
    <a href="{{ route('home') }}" class="text-sm font-semibold">Foro</a>
    <a href="#" class="text-sm font-semibold">Blog</a>
  </div>

  {{-- Derecha: login / usuario --}}
  <div class="ml-auto">
    @auth
      <div class="flex items-center gap-3">
        <span class="text-sm font-semibold">
          {{ auth()->user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-xs text-gray-500 hover:underline">Salir</button>
        </form>
      </div>
    @else
      <a href="{{ route('login') }}" class="text-sm font-semibold">Log in →</a>
    @endauth
  </div>
</nav>
