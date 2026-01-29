@extends("layouts.baseApp")

@section("content")

<main class="grid min-h-screen place-items-center {{--bg-gray-900--}} bg-gray-100 px-6 py-24 sm:py-32 lg:px-8">
  <div class="text-center">
    <p class="text-base font-semibold text-indigo-400">
      404
    </p>
    <h1 class="mt-4 text-5xl font-semibold tracking-tight text-balance text-indigo-500 sm:text-7xl">
      Página não encontrada
    </h1>
    <p class="mt-6 text-lg font-medium text-pretty text-gray-400 sm:text-xl/8">
      Desculpe, não conseguimos encontrar a página que você está procurando.
    </p>
    <div class="mt-10 flex items-center justify-center gap-x-6">
      <a href="{{ route('home') }}" class="rounded-md bg-indigo-500 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
        Voltar para home
      </a>
      {{-- <a href="#" class="text-sm font-semibold text-gray-300 hover:text-white">Contact support <span aria-hidden="true">&rarr;</span></a> --}}
    </div>
  </div>
</main>

@endsection