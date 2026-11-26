@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                🗂️ Gestão do Catálogo de Produtos — Procedimentos e Manuais
            </h1>
            <span class="bg-blue-500/20 text-blue-200 border border-blue-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Público-Alvo: Gerente e Admin
            </span>
        </div>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm">
                Procedimentos exclusivos de gestão para cadastro de novos produtos, parametrização de estoque mínimo e exclusão lógica
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-1.5">
                Novo Produto &bull; Estoque Mínimo (Gatilho de Alerta) &bull; Histórico Individual &bull; Soft Delete
            </p>
        </div>
    </div>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed mb-2">
            Enquanto todos os funcionários podem consultar produtos e realizar entradas/saídas, a <strong>criação, edição cadastral e exclusão de itens do catálogo</strong> são operações restritas aos perfis <strong>Gerente (<code>G</code>)</strong> e <strong>Administrador (<code>A</code>)</strong>.
        </p>
        <p class="text-sm text-white/80 leading-relaxed">
            Esta pasta documenta como estruturar o catálogo, definir o estoque mínimo que dispara alertas automáticos e auditar o histórico individual de cada produto.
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
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Visão Rápida da Gestão de Produtos</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_cadastro_produto-preenchimento.png',
                'caption' => 'Formulário de cadastro de novo produto com estoque mínimo e saldo inicial (/products/create).',
                'badge' => 'Novo Produto'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_editar_produto-historico_individual.png',
                'caption' => 'Tela de gerenciamento do produto com histórico individual de movimentações à direita.',
                'badge' => 'Gerenciar Produto'
            ])
        </div>
    </section>
@endsection
