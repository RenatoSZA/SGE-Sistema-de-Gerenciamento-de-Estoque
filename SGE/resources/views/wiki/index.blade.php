@extends('wiki.components.layout')

@section('wiki_content')
    <!-- Cabeçalho Principal Estilo Wiki IFAC -->
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow tracking-wide">
            🌐 SGE — Procedimentos, Manuais e Tutoriais
        </h1>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm md:text-base">
                Documentações e orientações para operação e gerenciamento do Sistema de Gerenciamento de Estoque
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-2">
                Controle de Estoque &bull; Movimentações &bull; Catálogo de Produtos &bull; Gestão de Equipe &bull; Auditoria
            </p>
        </div>

        <!-- Barra de Pesquisa Principal da Wiki -->
        <div class="mt-5 bg-black/20 border border-white/15 rounded-2xl p-4">
            <form action="{{ route('wiki.index') }}" method="GET" role="search" aria-label="Pesquisar tutoriais e palavras-chave na Wiki" class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <label for="wiki-main-search" class="sr-only">Pesquisar tópicos, palavras-chave, códigos ou procedimentos</label>
                    <svg aria-hidden="true" class="w-4 h-4 text-white/60 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input id="wiki-main-search"
                           type="search"
                           name="q"
                           value="{{ $searchQuery ?? '' }}"
                           placeholder="Pesquisar tópicos, palavras-chave, códigos (ex: matrícula, Mudar@123, estorno, CPF)..."
                           class="w-full bg-white/10 border border-white/15 focus:border-brand-yellow focus:ring-2 focus:ring-brand-yellow/60 text-white text-sm rounded-xl pl-10 pr-4 py-2.5 outline-none transition-colors placeholder:text-white/55">
                </div>

                <label for="wiki-role-filter" class="sr-only">Filtrar por perfil</label>
                <select id="wiki-role-filter"
                        name="role"
                        class="bg-brand-brown border border-white/15 focus:border-brand-yellow focus:ring-2 focus:ring-brand-yellow/60 text-white text-xs font-semibold rounded-xl px-3 py-2.5 outline-none">
                    <option value="">Todos os perfis</option>
                    <option value="Todos" @selected(($roleFilter ?? '') === 'Todos')>Acesso: Todos</option>
                    <option value="Gerente / Admin" @selected(($roleFilter ?? '') === 'Gerente / Admin')>Gerente / Admin</option>
                    <option value="Exclusivo Admin" @selected(($roleFilter ?? '') === 'Exclusivo Admin')>Exclusivo Admin</option>
                </select>

                <button type="submit"
                        class="bg-brand-yellow text-brand-brown font-black text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl hover:bg-white transition-colors shadow-sm shrink-0">
                    Pesquisar
                </button>
            </form>

            <!-- Atalhos de Palavras-chave Populares -->
            <div class="mt-3 flex flex-wrap items-center gap-1.5 text-[11px]">
                <span class="text-white/60 font-semibold mr-1">Sugestões:</span>
                @foreach(['matrícula', 'Mudar@123', 'estoque baixo', 'estorno', 'soft delete', 'CPF', 'chamado', 'avisos'] as $suggestion)
                    <a href="{{ route('wiki.index', ['q' => $suggestion]) }}"
                       class="px-2.5 py-0.5 rounded-full border transition-colors {{ ($searchQuery ?? '') === $suggestion ? 'bg-brand-yellow text-brand-brown border-brand-yellow font-black' : 'bg-white/5 text-white/80 border-white/15 hover:border-brand-yellow hover:text-brand-yellow font-medium' }}">
                        {{ $suggestion }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($searchResults !== null)
        @php
            $totalFolders = count($searchResults['folders']);
            $totalArticles = count($searchResults['articles']);
            $totalResults = $totalFolders + $totalArticles;
        @endphp

        <hr class="border-white/10 my-6">

        <!-- Resultados da Pesquisa -->
        <section class="mb-8" aria-live="polite">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg md:text-xl font-black text-brand-yellow flex items-center gap-2">
                        <span>🔍</span>
                        <span>Resultados da Pesquisa</span>
                    </h2>
                    <p class="text-xs text-white/75 mt-1">
                        @if($totalResults > 0)
                            Encontrado(s) <strong class="text-white">{{ $totalArticles }}</strong> {{ $totalArticles === 1 ? 'tutorial' : 'tutoriais' }}
                            @if($totalFolders > 0)
                                e <strong class="text-white">{{ $totalFolders }}</strong> {{ $totalFolders === 1 ? 'pasta' : 'pastas' }}
                            @endif
                            para <strong class="text-brand-yellow">"{{ $searchQuery }}"</strong>@if(!empty($roleFilter)) (Perfil: <strong>{{ $roleFilter }}</strong>)@endif.
                        @else
                            Nenhum resultado encontrado para <strong class="text-brand-yellow">"{{ $searchQuery }}"</strong>@if(!empty($roleFilter)) no perfil <strong>{{ $roleFilter }}</strong>@endif.
                        @endif
                    </p>
                </div>

                <a href="{{ route('wiki.index') }}"
                   class="text-xs font-bold text-white/85 hover:text-brand-yellow bg-white/10 hover:bg-white/15 border border-white/15 px-3.5 py-2 rounded-xl transition-colors">
                    &larr; Limpar pesquisa
                </a>
            </div>

            @if($totalResults === 0)
                <div class="bg-white/5 border border-white/15 rounded-2xl p-6 text-center">
                    <p class="text-sm font-bold text-white mb-2">Não encontramos tutoriais com essa combinação de termos.</p>
                    <p class="text-xs text-white/75 mb-4">
                        Tente usar palavras mais curtas (ex.: <em>senha</em>, <em>entrada</em>, <em>saída</em>, <em>auditoria</em>, <em>anexo</em>) ou remover o filtro de perfil.
                    </p>
                    <a href="{{ route('wiki.index') }}"
                       class="inline-block bg-brand-yellow text-brand-brown font-black text-xs uppercase px-4 py-2 rounded-xl hover:bg-white transition-colors">
                        Ver todo o catálogo da Wiki
                    </a>
                </div>
            @else
                @if($totalFolders > 0)
                    <div class="mb-6">
                        <h3 class="text-xs font-black uppercase tracking-wider text-white/70 mb-3">
                            📁 Pastas Relacionadas ({{ $totalFolders }})
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($searchResults['folders'] as $folderItem)
                                @php $fMeta = $folderItem['meta']; @endphp
                                <a href="{{ route('wiki.index', ['folder' => $folderItem['slug']]) }}"
                                   class="bg-white/5 hover:bg-white/10 border border-white/15 hover:border-brand-yellow rounded-2xl p-4 transition-all group block">
                                    <div class="flex items-start justify-between gap-2 mb-1.5">
                                        <span class="text-sm font-black text-brand-yellow group-hover:underline flex items-center gap-1.5">
                                            <span>{{ $fMeta['icon'] }}</span>
                                            <span>{!! \App\Http\Controllers\WikiController::highlightText($fMeta['short_title'], $searchQuery) !!}</span>
                                        </span>
                                        <span class="shrink-0 text-[10px] font-black uppercase px-2 py-0.5 rounded-full border {{ $fMeta['role'] === 'Todos' ? 'bg-green-500/20 text-green-300 border-green-400/40' : 'bg-blue-500/20 text-blue-200 border-blue-400/40' }}">
                                            {{ $fMeta['role'] }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-white/80 leading-relaxed">
                                        {!! \App\Http\Controllers\WikiController::highlightText($fMeta['description'], $searchQuery) !!}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($totalArticles > 0)
                    <div>
                        <h3 class="text-xs font-black uppercase tracking-wider text-white/70 mb-3">
                            📄 Tutoriais Encontrados ({{ $totalArticles }})
                        </h3>
                        <div class="flex flex-col gap-3">
                            @foreach($searchResults['articles'] as $articleItem)
                                @php
                                    $fMeta = $articleItem['folderMeta'];
                                    $pMeta = $articleItem['pageMeta'];
                                @endphp
                                <a href="{{ route('wiki.index', ['folder' => $articleItem['folderSlug'], 'page' => $articleItem['pageSlug']]) }}"
                                   class="bg-white/5 hover:bg-white/10 border border-white/15 hover:border-brand-yellow rounded-2xl p-4 transition-all group block">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                        <span class="text-[11px] font-bold text-white/75 bg-black/25 px-2.5 py-0.5 rounded-full">
                                            {{ $fMeta['icon'] }} {{ $fMeta['short_title'] }}
                                        </span>
                                        <span class="shrink-0 text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full border {{ $pMeta['role'] === 'Todos' ? 'bg-green-500/20 text-green-300 border-green-400/40' : ($pMeta['role'] === 'Exclusivo Admin' ? 'bg-red-500/20 text-red-200 border-red-400/40' : 'bg-blue-500/20 text-blue-200 border-blue-400/40') }}">
                                            {{ $pMeta['role'] }}
                                        </span>
                                    </div>

                                    <h4 class="text-sm md:text-base font-black text-brand-yellow group-hover:underline">
                                        📄 {!! \App\Http\Controllers\WikiController::highlightText($pMeta['title'], $searchQuery) !!}
                                    </h4>

                                    <p class="text-xs text-white/85 mt-1 leading-relaxed">
                                        {!! \App\Http\Controllers\WikiController::highlightText($pMeta['summary'], $searchQuery) !!}
                                    </p>

                                    @if(!empty($articleItem['snippet']))
                                        <p class="mt-2.5 text-[11px] text-white/70 bg-black/20 border-l-2 border-brand-yellow/60 pl-3 py-1.5 rounded-r-lg leading-relaxed">
                                            {!! \App\Http\Controllers\WikiController::highlightText($articleItem['snippet'], $searchQuery) !!}
                                        </p>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </section>
    @else

    <hr class="border-white/10 my-6">

    <!-- Visão Geral -->
    <section class="mb-8">
        <h2 class="text-lg md:text-xl font-black text-brand-yellow mb-3 flex items-center gap-2">
            <span>📌</span> <span>Visão Geral</span>
        </h2>
        <p class="text-white/90 text-sm leading-relaxed mb-2">
            Esta página reúne os procedimentos operacionais, manuais e tutoriais passo a passo relacionados à administração e operação diária do <strong>SGE (Sistema de Gerenciamento de Estoque)</strong>.
        </p>
        <p class="text-white/80 text-sm leading-relaxed">
            Os materiais disponibilizados estão organizados em <strong>7 pastas temáticas</strong> e têm como objetivo auxiliar funcionários, gerentes e administradores na execução padronizada de consultas, entradas e saídas de mercadorias, auditoria de histórico e gestão de usuários.
        </p>
    </section>

    <hr class="border-white/10 my-6">

    <!-- Tutoriais Disponíveis (Pastas e Subitens) -->
    <section class="mb-8">
        <h2 class="text-lg md:text-xl font-black text-brand-yellow mb-4 flex items-center gap-2">
            <span>📚</span> <span>Tutoriais Disponíveis por Pasta</span>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($catalog as $folderSlug => $folderMeta)
                <div class="bg-white/5 border border-white/15 hover:border-brand-yellow/60 rounded-2xl p-5 flex flex-col justify-between transition-all">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <a href="{{ route('wiki.index', ['folder' => $folderSlug]) }}" class="text-base font-black text-brand-yellow hover:underline flex items-center gap-2">
                                <span>{{ $folderMeta['icon'] }}</span>
                                <span>{{ $folderMeta['short_title'] }}</span>
                            </a>
                            <span class="shrink-0 text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full border {{ $folderMeta['role'] === 'Todos' ? 'bg-green-500/20 text-green-300 border-green-400/40' : 'bg-blue-500/20 text-blue-200 border-blue-400/40' }}">
                                {{ $folderMeta['role'] }}
                            </span>
                        </div>
                        <p class="text-white/75 text-xs mb-3 leading-relaxed">
                            {{ $folderMeta['description'] }}
                        </p>
                        <ul class="flex flex-col gap-1.5 border-t border-white/10 pt-3">
                            @foreach($folderMeta['pages'] as $pageSlug => $pageMeta)
                                <li>
                                    <a href="{{ route('wiki.index', ['folder' => $folderSlug, 'page' => $pageSlug]) }}"
                                       class="text-xs text-white/90 hover:text-brand-yellow font-semibold flex items-start gap-1.5 group">
                                        <span class="shrink-0">📄</span>
                                        <span class="group-hover:underline">{{ $pageMeta['title'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/10 flex justify-end">
                        <a href="{{ route('wiki.index', ['folder' => $folderSlug]) }}" class="text-xs font-black text-brand-yellow hover:underline">
                            Abrir pasta {{ $folderMeta['dir'] }} &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <hr class="border-white/10 my-6">

    <!-- Objetivos dos Tutoriais -->
    <section class="mb-8">
        <h2 class="text-lg md:text-xl font-black text-brand-yellow mb-3 flex items-center gap-2">
            <span>✅</span> <span>Objetivos dos Tutoriais</span>
        </h2>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-1.5">
            <li>Padronizar as rotinas de cadastro, entrada, saída e conferência de estoque no SGE;</li>
            <li>Facilitar o treinamento inicial (<em>onboarding</em>) de novos colaboradores no próprio sistema;</li>
            <li>Melhorar a navegação, o preenchimento de justificativas e a localização de informações de auditoria;</li>
            <li>Apoiar gerentes e administradores na configuração de alertas de estoque mínimo e gestão de equipe;</li>
            <li>Incentivar boas práticas de segurança da conta, organização cadastral e rastreabilidade.</li>
        </ul>
    </section>

    <hr class="border-white/10 my-6">

    <!-- Demonstração Visual da Wiki do SGE -->
    <section class="mb-8">
        <h2 class="text-lg md:text-xl font-black text-brand-yellow mb-3 flex items-center gap-2">
            <span>🖼️</span> <span>Visão Geral Ilustrada da Wiki do SGE</span>
        </h2>
        <p class="text-xs md:text-sm text-white/80 mb-4">
            Abaixo estão as capturas da estrutura de navegação desta Central de Documentação (Catálogo Principal, Índice de Módulo, Leitura de Artigo e Proteção 404 contra rotas inexistentes):
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_wiki-catalogo_principal.png',
                'caption' => 'Catálogo principal da Wiki do SGE com os 7 módulos temáticos (/wiki).',
                'badge' => 'Catálogo Wiki'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_wiki-modulo_indice.png',
                'caption' => 'Índice de artigos dentro de uma pasta temática (/wiki/acesso-e-conta).',
                'badge' => 'Índice de Pasta'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_wiki-artigo_leitura.png',
                'caption' => 'Página de leitura passo a passo de um tutorial (/wiki/acesso-e-conta/login-por-matricula).',
                'badge' => 'Leitura de Artigo'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_wiki-protecao_404.png',
                'caption' => 'Proteção 404 Not Found contra acesso a pastas ou artigos inexistentes (/wiki/pasta-inexistente).',
                'badge' => 'Segurança 404'
            ])
        </div>
    </section>

    <hr class="border-white/10 my-6">

    <!-- Informações Importantes -->
    <section class="mb-8 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base md:text-lg font-black text-brand-yellow mb-2 flex items-center gap-2">
            <span>⚠️</span> <span>Informações Importantes</span>
        </h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li><strong>Padrão de Matrícula:</strong> O login utiliza a matrícula institucional iniciada por <code>F</code> (Funcionário), <code>G</code> (Gerente) ou <code>A</code> (Admin) seguida de 8 dígitos numéricos;</li>
            <li><strong>Senha Inicial Padrão:</strong> Todo novo funcionário recebe a senha temporária <code>Mudar@123</code> e deve alterá-la imediatamente no primeiro acesso;</li>
            <li><strong>Imutabilidade do Histórico:</strong> Movimentações de entrada e saída não podem ser apagadas. Correções devem ser realizadas via movimentação inversa com justificativa na observação;</li>
            <li><strong>Permissões por Perfil:</strong> Algumas telas e botões de edição variam conforme o nível de acesso do usuário logado.</li>
        </ul>
    </section>

    <!-- Suporte -->
    <section class="bg-white/5 border border-white/15 rounded-2xl p-5">
        <h2 class="text-base md:text-lg font-black text-brand-yellow mb-2 flex items-center gap-2">
            <span>🛠️</span> <span>Suporte</span>
        </h2>
        <p class="text-xs md:text-sm text-white/85 mb-3">
            Caso encontre dificuldades de acesso, permissões insuficientes ou problemas relacionados às operações do SGE:
        </p>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1 mb-4">
            <li>Abra um chamado técnico na <a href="{{ route('support.index') }}" class="text-brand-yellow font-bold underline">Central de Suporte</a> do SGE;</li>
            <li>Selecione o assunto correspondente e informe detalhadamente a solicitação;</li>
            <li>Anexe evidências (prints de tela em JPG/PNG ou documentos em PDF de até 5 MB) quando necessário;</li>
            <li>Informe o código <code>#ID</code> do produto ou a matrícula relacionada ao problema.</li>
        </ul>
    </section>
    @endif
@endsection
