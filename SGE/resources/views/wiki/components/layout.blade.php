@extends('layouts.sge')

@section('title', isset($currentPage) ? 'Wiki: ' . $currentPage['title'] : (isset($currentFolder) ? 'Wiki: ' . $currentFolder['title'] : 'Wiki SGE - Tutoriais e Manuais'))

@section('content')
<div class="flex-1 flex flex-col md:flex-row gap-6 h-full overflow-hidden w-full">

    <!-- COLUNA ESQUERDA: Árvore de Pastas e Tópicos da Wiki (Estilo Wiki.js / IFAC) -->
    <aside aria-label="Navegação da Wiki do SGE"
           class="w-full md:w-[320px] shrink-0 bg-brand-brown rounded-3xl p-5 shadow-xl flex flex-col overflow-hidden h-auto max-h-[340px] md:max-h-none md:h-full"
           x-data="{
               activeFolder: '{{ $currentFolderKey ?? '' }}',
               query: @js($searchQuery ?? ''),
               index: @js($sidebarSearchIndex ?? ['folders' => [], 'pages' => []]),
               folderPages: @js(collect($catalog)->map(fn ($meta) => array_keys($meta['pages']))->all()),
               normalize(str) {
                   return (str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
               },
               tokens() {
                   const cleaned = this.normalize(this.query).trim();
                   return cleaned === '' ? [] : cleaned.split(/\s+/).filter(Boolean);
               },
               isSearching() {
                   return this.tokens().length > 0;
               },
               pageMatches(folderSlug, pageSlug) {
                   const toks = this.tokens();
                   if (toks.length === 0) return true;
                   const haystack = (this.index.pages[folderSlug + '/' + pageSlug] || '') + ' ' + (this.index.folders[folderSlug] || '');
                   return toks.every((t) => haystack.includes(t));
               },
               folderMatches(folderSlug) {
                   const toks = this.tokens();
                   if (toks.length === 0) return true;
                   const folderText = this.index.folders[folderSlug] || '';
                   if (toks.every((t) => folderText.includes(t))) return true;
                   const pages = this.folderPages[folderSlug] || [];
                   return pages.some((p) => this.pageMatches(folderSlug, p));
               },
               matchingPageCount() {
                   if (!this.isSearching()) return 0;
                   let count = 0;
                   for (const [fSlug, pages] of Object.entries(this.folderPages)) {
                       for (const pSlug of pages) {
                           if (this.pageMatches(fSlug, pSlug)) count++;
                       }
                   }
                   return count;
               },
               anyMatch() {
                   if (!this.isSearching()) return true;
                   return Object.keys(this.folderPages).some((fSlug) => this.folderMatches(fSlug));
               }
           }"
           @keydown.window="if ($event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName) && !document.activeElement?.isContentEditable) { $event.preventDefault(); $refs.wikiSearchInput.focus(); }">
        <div class="flex items-center justify-between border-b border-white/15 pb-3 mb-3">
            <a href="{{ route('wiki.index') }}" class="flex items-center gap-2 text-brand-yellow font-black text-base tracking-wide hover:underline focus:outline-none">
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path></svg>
                <span>WIKI SGE • MANUAIS</span>
            </a>
            <span class="bg-brand-yellow/20 text-brand-yellow border border-brand-yellow/40 text-[10px] font-black px-2 py-0.5 rounded-full uppercase">
                v1.0
            </span>
        </div>

        <!-- Barra de Pesquisa Rápida da Wiki -->
        <form action="{{ route('wiki.index') }}" method="GET" role="search" aria-label="Pesquisar na Wiki do SGE" class="mb-3">
            <label for="wiki-sidebar-search" class="sr-only">Pesquisar tópicos, palavras-chave ou tutoriais na Wiki</label>
            <div class="relative flex items-center">
                <svg aria-hidden="true" class="w-4 h-4 text-white/60 absolute left-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input id="wiki-sidebar-search"
                       x-ref="wikiSearchInput"
                       x-model="query"
                       type="search"
                       name="q"
                       value="{{ $searchQuery ?? '' }}"
                       placeholder="Pesquisar tópicos, palavras..."
                       autocomplete="off"
                       class="w-full bg-white/10 border border-white/15 focus:border-brand-yellow focus:ring-2 focus:ring-brand-yellow/60 text-white text-xs rounded-xl pl-9 pr-8 py-2 outline-none transition-colors placeholder:text-white/55">
                <button type="button"
                        x-show="query.length > 0"
                        x-cloak
                        @click="query = ''; $refs.wikiSearchInput.focus()"
                        aria-label="Limpar pesquisa"
                        class="absolute right-2.5 text-white/60 hover:text-brand-yellow focus:outline-none">
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div x-show="isSearching()" x-cloak class="mt-1.5 flex items-center justify-between text-[11px] text-white/75 px-1">
                <span x-text="matchingPageCount() + (matchingPageCount() === 1 ? ' tutorial encontrado' : ' tutoriais encontrados')"></span>
                <button type="submit" class="text-brand-yellow font-bold hover:underline focus:outline-none">
                    Ver resultados &crarr;
                </button>
            </div>
        </form>

        <nav aria-label="Tópicos e Pastas da Wiki" class="flex-1 overflow-y-auto pr-1 custom-scrollbar flex flex-col gap-2">
            <!-- Link Raiz -->
            <a href="{{ route('wiki.index') }}"
               x-show="!isSearching()"
               class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold transition-colors {{ $currentFolderKey === null && empty($searchQuery) ? 'bg-brand-yellow text-brand-brown shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
                <span>🌐</span>
                <span>Início — Portal de Tutoriais</span>
            </a>

            @foreach($catalog as $folderSlug => $folderMeta)
                @php
                    $isFolderActive = $currentFolderKey === $folderSlug;
                @endphp
                <div class="border border-white/10 rounded-xl overflow-hidden bg-white/5"
                     x-show="!isSearching() || folderMatches('{{ $folderSlug }}')">
                    <div class="flex items-center justify-between px-3 py-2 {{ $isFolderActive && $currentPageKey === null ? 'bg-brand-yellow text-brand-brown font-black' : 'text-white font-bold hover:bg-white/10' }} transition-colors">
                        <a href="{{ route('wiki.index', ['folder' => $folderSlug]) }}" class="flex items-center gap-2 text-xs flex-1 truncate">
                            <span>{{ $folderMeta['icon'] }}</span>
                            <span class="truncate">{{ $folderMeta['short_title'] }}</span>
                        </a>
                        <button type="button"
                                @click="activeFolder === '{{ $folderSlug }}' ? activeFolder = '' : activeFolder = '{{ $folderSlug }}'"
                                aria-label="Expandir pasta {{ $folderMeta['short_title'] }}"
                                class="p-1 rounded hover:bg-black/10 focus:outline-none">
                            <svg class="w-3.5 h-3.5 transform transition-transform" :class="(isSearching() || activeFolder === '{{ $folderSlug }}') ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </div>

                    <div x-show="isSearching() ? folderMatches('{{ $folderSlug }}') : activeFolder === '{{ $folderSlug }}'" class="border-t border-white/10 bg-black/20 px-2 py-1.5 flex flex-col gap-1" style="display: none;">
                        @foreach($folderMeta['pages'] as $pageSlug => $pageMeta)
                            @php
                                $isPageActive = $isFolderActive && $currentPageKey === $pageSlug;
                            @endphp
                            <a href="{{ route('wiki.index', ['folder' => $folderSlug, 'page' => $pageSlug]) }}"
                               x-show="!isSearching() || pageMatches('{{ $folderSlug }}', '{{ $pageSlug }}')"
                               class="flex items-start gap-1.5 px-2.5 py-1.5 rounded-lg text-[11px] leading-snug transition-colors {{ $isPageActive ? 'bg-brand-yellow text-brand-brown font-black shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white font-medium' }}">
                                <span class="shrink-0">📄</span>
                                <span>{{ $pageMeta['title'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Estado vazio do filtro rápido -->
            <div x-show="isSearching() && !anyMatch()" x-cloak class="text-center py-6 px-3 bg-white/5 border border-white/10 rounded-xl">
                <p class="text-xs text-white/80 font-semibold">Nenhum tópico encontrado para "<span class="text-brand-yellow" x-text="query"></span>".</p>
                <button type="button" @click="query = ''; $refs.wikiSearchInput.focus()" class="mt-2 text-[11px] text-brand-yellow font-bold hover:underline">
                    Limpar filtro
                </button>
            </div>
        </nav>

        <!-- Rodapé rápido da sidebar da Wiki -->
        <div class="mt-3 pt-3 border-t border-white/15 flex items-center justify-between text-xs text-white/75">
            <span>Precisa de ajuda técnica?</span>
            <a href="{{ route('support.index') }}" class="text-brand-yellow font-bold hover:underline">Abrir Chamado &rarr;</a>
        </div>
    </aside>

    <!-- COLUNA DIREITA: Conteúdo do Documento da Wiki -->
    <section aria-labelledby="wiki-article-title" class="flex-1 bg-brand-brown rounded-3xl p-6 md:p-8 shadow-xl flex flex-col overflow-y-auto custom-scrollbar h-full text-white">

        <!-- Breadcrumb de Navegação (Estilo Wiki.js) -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-white/70 mb-4 pb-3 border-b border-white/10">
            <a href="{{ route('wiki.index') }}" class="text-brand-yellow font-bold hover:underline">🌐 Wiki SGE</a>
            @if(!empty($searchQuery) && !$currentFolder)
                <span>/</span>
                <span class="text-white font-semibold">🔍 Pesquisa: "{{ $searchQuery }}"</span>
            @endif
            @if($currentFolder)
                <span>/</span>
                <a href="{{ route('wiki.index', ['folder' => $currentFolderKey]) }}" class="{{ $currentPage ? 'text-brand-yellow font-bold hover:underline' : 'text-white font-semibold' }}">
                    📁 {{ $currentFolder['dir'] }}
                </a>
            @endif
            @if($currentPage)
                <span>/</span>
                <span class="text-white/90 font-semibold truncate">📄 {{ $currentPageKey }}</span>
            @endif
        </nav>

        <!-- Corpo Principal do Artigo -->
        <div class="flex-1">
            @yield('wiki_content')
        </div>

        <!-- Rodapé Institucional Padrão Wiki IFAC -->
        <footer class="mt-10 pt-6 border-t border-white/15 text-center">
            <h3 class="text-brand-yellow font-black text-sm tracking-wide uppercase">
                🏛️ Equipe de Desenvolvimento e Documentação — SGE
            </h3>
            <p class="text-white/70 text-xs mt-1">
                Documentação institucional desenvolvida para apoiar a organização, capacitação e padronização das operações no Sistema de Gerenciamento de Estoque.
            </p>
        </footer>

    </section>

</div>
@endsection
