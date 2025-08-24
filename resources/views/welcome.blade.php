<header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
    <title>Bem vindo!</title>
    {{-- Verifica se a rota de login existe --}}
    @if (Route::has('login'))
        {{-- Navegação da barra de cabeçalho --}}
        <nav class="flex items-center justify-end gap-4">
            {{-- Se o usuário estiver autenticado --}}
            @auth
                <a
                    href="{{ url('/home') }}"
                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                >
                    Feed
                </a>
            {{-- Caso contrário, se o usuário não estiver autenticado --}}
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                >
                    Entrar
                </a>

                {{-- Verifica se a rota de registro existe --}}
                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                        Cadastrar
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</header>
