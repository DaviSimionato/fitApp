@extends("layouts.baseApp")

@section("title", "Home - Fit App")

@section("content")
<div class="min-h-screen bg-linear-to-b from-slate-50 to-slate-100 px-4 py-10">
    <div class="mx-auto w-full max-w-5xl">

        {{-- Header / Badge (mesma vibe do login) --}}
        <div class="mb-8 flex items-center justify-center">
            <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white/70 backdrop-blur px-4 py-3 shadow-sm">
                <div class="h-11 w-11 rounded-2xl bg-linear-to-br from-blue-500 to-indigo-500"></div>
                <div class="leading-tight">
                    <div class="text-slate-900 font-semibold">Fit App</div>
                    <div class="text-sm text-slate-500">
                        @auth
                            Bem-vindo de volta
                        @else
                            Sua base de treinos e nutrição
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- Conteúdo --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Hero / Boas-vindas --}}
            <div class="lg:col-span-2">
                <div class="rounded-2xl border border-slate-200 bg-white/80 backdrop-blur shadow-sm">
                    <div class="p-6 sm:p-8">
                        @auth
                            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900">
                                Olá, {{ auth()->user()->name ?? 'atleta' }} 👋
                            </h1>
                            <p class="mt-2 text-slate-600">
                                Continue seu progresso: acompanhe treinos, metas e histórico em um só lugar.
                            </p>

                            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                                <a href="{{ Route::has('dashboard') ?? '#' }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                                    Ir para o dashboard
                                </a>

                                <a href="{{ Route::has('profile.edit') ?? '#' }}"
                                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-slate-50">
                                    Editar perfil
                                </a>

                                <a href="{{ route('logout') }}"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-slate-50"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                     Sair
                                </a>

                                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                                     @csrf
                                </form>
                            </div>
                        @else
                            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 text-center">
                                Organize seus treinos e sua dieta em um fluxo simples
                            </h1>
                            <p class="mt-2 text-slate-600 text-center">
                                Faça login para acessar suas rotinas, metas e acompanhar evolução.
                            </p>

                            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center rounded-xl  px-5 py-3 text-sm font-semibold text-white shadow-sm bg-linear-to-r from-blue-600 to-indigo-600 hover:to-indigo-500 hover:bg-linear-to-l transition">
                                    Entrar
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-slate-50">
                                        Criar conta
                                    </a>
                                @endif
                            </div>
                        @endauth

                        {{-- Info bar --}}
                        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="text-xs font-semibold text-slate-500">Status</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">
                                    @auth Ativo @else Visitante @endauth
                                </div>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="text-xs font-semibold text-slate-500">Foco</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">Consistência</div>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="text-xs font-semibold text-slate-500">Hoje</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ now()->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Seção secundária --}}
                <div class="mt-6 rounded-2xl border border-slate-200 bg-white/80 backdrop-blur shadow-sm">
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">Atalhos</h2>
                                <p class="mt-1 text-sm text-slate-600">Acesse rápido o que você mais usa.</p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <a href="{{ route::has('workouts.index') ?? '#' }}"
                               class="group rounded-xl border border-slate-200 bg-white px-4 py-4 shadow-sm hover:bg-slate-50">
                                <div class="text-sm font-semibold text-slate-900 group-hover:text-slate-950">Treinos</div>
                                <div class="mt-1 text-sm text-slate-600">Ver rotinas e histórico</div>
                            </a>

                            <a href="{{ route::has('nutrition.index') ?? '#' }}"
                               class="group rounded-xl border border-slate-200 bg-white px-4 py-4 shadow-sm hover:bg-slate-50">
                                <div class="text-sm font-semibold text-slate-900 group-hover:text-slate-950">Nutrição</div>
                                <div class="mt-1 text-sm text-slate-600">Macros e registros</div>
                            </a>

                            <a href="{{ route::has('goals.index') ?? '#' }}"
                               class="group rounded-xl border border-slate-200 bg-white px-4 py-4 shadow-sm hover:bg-slate-50">
                                <div class="text-sm font-semibold text-slate-900 group-hover:text-slate-950">Metas</div>
                                <div class="mt-1 text-sm text-slate-600">Definir e acompanhar</div>
                            </a>

                            <a href="{{ route::has('settings') ?? '#' }}"
                               class="group rounded-xl border border-slate-200 bg-white px-4 py-4 shadow-sm hover:bg-slate-50">
                                <div class="text-sm font-semibold text-slate-900 group-hover:text-slate-950">Configurações</div>
                                <div class="mt-1 text-sm text-slate-600">Preferências e conta</div>
                            </a>
                        </div>

                        {{-- Observação: ajuste as rotas acima conforme seu projeto --}}
                        <p class="mt-4 text-xs text-slate-500 text-center">
                            Mais atalhos personalizáveis em breve!
                        </p>
                    </div>
                </div>
            </div>

            {{-- Coluna lateral --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white/80 backdrop-blur shadow-sm">
                    <div class="p-6">
                        <h3 class="text-sm font-semibold text-slate-900">Resumo</h3>
                        <p class="mt-2 text-sm text-slate-600">
                            Centralize suas métricas e mantenha o foco no que importa.
                        </p>

                        <div class="mt-4 space-y-3">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="text-xs font-semibold text-slate-500">Treino do dia</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">—</div>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="text-xs font-semibold text-slate-500">Calorias</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">—</div>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="text-xs font-semibold text-slate-500">Proteína</div>
                                <div class="mt-1 text-sm font-semibold text-slate-900">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white/80 backdrop-blur shadow-sm">
                    <div class="p-6">
                        <h3 class="text-sm font-semibold text-slate-900">Ações rápidas</h3>

                        <div class="mt-4 flex flex-col gap-3">
                            @auth
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-slate-50">
                                        Sair
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}"
                                   class="w-full rounded-xl px-4 py-3 text-center text-sm font-semibold text-white      shadow-sm bg-linear-to-r from-blue-600 to-indigo-600 hover:bg-linear-to-br
                                   transition">
                                    Entrar
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Rodapé --}}
        <div class="mt-10 text-center text-xs text-slate-500">
            © {{ now()->year }} Fit App
        </div>
    </div>
</div>
<x-statusToast />
@endsection