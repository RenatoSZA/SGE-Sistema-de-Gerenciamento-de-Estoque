@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                🔄 Histórico Geral e Auditoria de Movimentações — Visão Geral
            </h1>
            <span class="bg-green-500/20 text-green-300 border border-green-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Público-Alvo: Todos os Usuários
            </span>
        </div>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm">
                Orientações para rastreabilidade completa, filtros por tipo e auditoria nominal de operações no estoque
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-1.5">
                Rastreabilidade &bull; Livro-Razão Imutável &bull; Filtros por Tipo &bull; Busca por Responsável e Nota
            </p>
        </div>
    </div>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed mb-2">
            A tela <strong>Histórico Geral do Estoque</strong> (<code>/historico</code>) funciona como o livro-razão de auditoria do SGE, exibindo todas as entradas e saídas realizadas desde a implantação do sistema (paginadas em 30 registros por página).
        </p>
        <p class="text-sm text-white/80 leading-relaxed">
            Mesmo quando um produto é excluído do catálogo ativo (via <em>Soft Delete</em>), todas as suas movimentações históricas permanecem preservadas e consultáveis nesta tela.
        </p>
    </section>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-4">📚 Tutoriais Disponíveis nesta Pasta</h2>
        <div class="flex flex-col gap-3">
            @foreach($currentFolder['pages'] as $pageSlug => $pageMeta)
                <a href="{{ route('wiki.index', ['folder' => $currentFolderKey, 'page' => $pageSlug]) }}"
                   class="bg-white/5 hover:bg-white/10 border border-white/15 hover:border-brand-yellow rounded-2xl p-4 transition-all flex items-start justify-between gap-4 group">
                    <div>
                        <h3 class="text-sm md:text-base font-black text-brand-yellow group-hover:underline">
                            📄 {{ $pageMeta['title'] }}
                        </h3>
                        <p class="text-xs text-white/80 mt-1">{{ $pageMeta['summary'] }}</p>
                    </div>
                    <span class="text-brand-yellow font-black text-sm shrink-0">&rarr;</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mb-4">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Visão Rápida do Histórico Geral</h2>
        <div class="grid grid-cols-1 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-listagem_geral.png',
                'caption' => 'Relatório de Histórico Geral do Estoque (/historico) exibindo data/hora, tipo, produto, responsável, observação e quantidade.',
                'badge' => 'Histórico Geral'
            ])
        </div>
    </section>
@endsection
