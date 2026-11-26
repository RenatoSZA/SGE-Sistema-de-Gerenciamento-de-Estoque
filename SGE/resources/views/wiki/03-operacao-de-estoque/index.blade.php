@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                📦 Operação de Estoque — Procedimentos de Entrada e Saída
            </h1>
            <span class="bg-green-500/20 text-green-300 border border-green-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Público-Alvo: Todos os Usuários
            </span>
        </div>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm">
                Manuais operacionais para consulta de saldo, identificação de estoque crítico e lançamentos de entrada, saída e estorno
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-1.5">
                Catálogo de Produtos &bull; Entrada (+ Adicionar) &bull; Saída (- Remover) &bull; Alerta de Estoque Baixo
            </p>
        </div>
    </div>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed mb-2">
            O módulo <strong>Produtos em Estoque</strong> (<code>/products</code>) é o coração operacional do SGE. Nele, qualquer colaborador autenticado pode consultar a quantidade disponível de cada item e registrar entradas ou saídas em poucos cliques através do <strong>Modal de Ajuste Rápido</strong>.
        </p>
        <p class="text-sm text-white/80 leading-relaxed">
            Todas as movimentações realizadas atualizam o saldo instantaneamente com bloqueio transacional (evitando conflitos quando dois operadores movimentam o mesmo item ao mesmo tempo) e registram automaticamente o responsável no histórico.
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
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Visão Rápida da Operação de Estoque</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-listagem_geral.png',
                'caption' => 'Catálogo geral de produtos em estoque (/products) com indicadores de saldo e ações.',
                'badge' => 'Catálogo Geral'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-modal_entrada_estoque.png',
                'caption' => 'Modal de Ajuste Rápido de Estoque para entradas (+ Adicionar) e saídas (- Remover).',
                'badge' => 'Modal Ajuste'
            ])
        </div>
    </section>
@endsection
