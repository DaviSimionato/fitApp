@extends("layouts.baseApp")

@section("title", "Criar conta - Fit App")

@section("content")
<div class="min-h-screen flex items-center justify-center bg-linear-to-b from-slate-50 to-slate-100 px-4 py-10">
    <div class="w-full max-w-md">
        {{-- Header --}}
        <a href="{{route("home")}}">
            <div class="mb-6 flex items-center justify-center">
                <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white/70 backdrop-blur px-4 py-3 shadow-sm">
                    <div class="h-11 w-11 rounded-2xl bg-linear-to-br from-blue-500 to-indigo-500"></div>
                    <div class="leading-tight">
                        <div class="text-slate-900 font-semibold">Fit App</div>
                        <div class="text-sm text-slate-500">Acesse sua conta</div>
                    </div>
                </div>
            </div>
        </a>

        {{-- Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white/80 backdrop-blur shadow-xl shadow-slate-200/40">
            <div class="p-6 sm:p-7">
                <h1 class="text-xl font-semibold text-slate-900">Cadastro</h1>
                <p class="mt-1 text-sm text-slate-500">Preencha os dados para começar.</p>

                {{-- Alerts --}}
                @if (session('status'))
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 text-sm">
                        <div class="font-semibold mb-1">Ops! Verifique os campos.</div>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-6 space-y-4" method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Nome --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Nome</label>
                        <div class="mt-1">
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400
                                       shadow-sm outline-none transition
                                       focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15"
                                placeholder="Seu nome"
                            >
                        </div>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
                        <div class="mt-1">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400
                                       shadow-sm outline-none transition
                                       focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15"
                                placeholder="seuemail@exemplo.com"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Senha --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Senha</label>
                        <div class="mt-1 relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900
                                       shadow-sm outline-none transition
                                       focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15"
                                placeholder="••••••••"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 flex items-center px-4 cursor-pointer
                                text-slate-500 hover:text-slate-700"
                                onclick="
                                    const i = document.getElementById('password');
                                    i.type = i.type === 'password' ? 'text' : 'password';
                                    this.setAttribute('aria-pressed', i.type === 'text');
                                "
                                aria-pressed="false"
                                aria-label="Mostrar/ocultar senha"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 4.5c-4.2 0-7.7 3.1-9 7.4a1 1 0 0 0 0 .2C2.3 16.4 5.8 19.5 10 19.5s7.7-3.1 9-7.4a1 1 0 0 0 0-.2C17.7 7.6 14.2 4.5 10 4.5Zm0 12.2a4.8 4.8 0 1 1 0-9.6 4.8 4.8 0 0 1 0 9.6Z" />
                                    <path d="M10 8.3a3.1 3.1 0 1 0 0 6.2 3.1 3.1 0 0 0 0-6.2Z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirmar Senha --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmar senha</label>
                        <div class="mt-1 relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900
                                       shadow-sm outline-none transition
                                       focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/15"
                                placeholder="••••••••"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 flex items-center px-4 cursor-pointer
                                text-slate-500 hover:text-slate-700"
                                onclick="
                                    const i = document.getElementById('password_confirmation');
                                    i.type = i.type === 'password' ? 'text' : 'password';
                                    this.setAttribute('aria-pressed', i.type === 'text');
                                "
                                aria-pressed="false"
                                aria-label="Mostrar/ocultar senha"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 4.5c-4.2 0-7.7 3.1-9 7.4a1 1 0 0 0 0 .2C2.3 16.4 5.8 19.5 10 19.5s7.7-3.1 9-7.4a1 1 0 0 0 0-.2C17.7 7.6 14.2 4.5 10 4.5Zm0 12.2a4.8 4.8 0 1 1 0-9.6 4.8 4.8 0 0 1 0 9.6Z" />
                                    <path d="M10 8.3a3.1 3.1 0 1 0 0 6.2 3.1 3.1 0 0 0 0-6.2Z" />
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Termos / Info --}}
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Ao criar uma conta, você concorda com nossos termos e políticas.
                    </p>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-linear-to-r from-blue-600 to-indigo-600 px-4 py-3 font-semibold text-white
                               shadow-lg shadow-blue-600/20 transition
                               hover:brightness-[1.02] hover:cursor-pointer active:translate-y-px
                               focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                    >
                        Criar conta
                    </button>

                    {{-- Social (opcional) --}}
                    @if (Route::has('auth.google.redirect'))
                        {{-- Divider --}}
                        <div class="flex items-center gap-3 py-1">
                            <div class="h-px w-full bg-slate-200"></div>
                            <span class="text-xs text-slate-500">ou</span>
                            <div class="h-px w-full bg-slate-200"></div>
                        </div>

                        {{-- Google --}}
                        <a
                            href="{{ route('auth.google.redirect') }}"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 font-semibold text-slate-700
                                   shadow-sm transition hover:shadow-md hover:bg-slate-50 active:translate-y-px"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="h-5 w-5">
                                <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303C33.657 32.657 29.192 36 24 36c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.957 3.043l5.657-5.657C34.079 6.053 29.301 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                <path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.957 3.043l5.657-5.657C34.079 6.053 29.301 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                                <path fill="#4CAF50" d="M24 44c5.091 0 9.788-1.949 13.313-5.122l-6.149-5.205C29.109 35.091 26.684 36 24 36c-5.171 0-9.618-3.317-11.264-7.946l-6.53 5.03C9.518 39.556 16.227 44 24 44z"/>
                                <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.139 5.673l.003-.002 6.149 5.205C36.88 39.29 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                            </svg>
                            Continuar com Google
                        </a>
                    @endif

                    {{-- Login --}}
                    @if (Route::has('login'))
                        <p class="pt-2 text-center text-sm text-slate-600">
                            Já tem conta?
                            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Entrar</a>
                        </p>
                    @endif
                </form>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-slate-500">
            © {{ date('Y') }} Fit App • Todos os direitos reservados
        </p>
    </div>
</div>
@endsection

