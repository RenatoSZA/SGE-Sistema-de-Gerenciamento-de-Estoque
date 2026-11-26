@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Exclusão Segura de Produtos e Preservação de Histórico
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 05-gestao-de-produtos &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Gerenciar Produto
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como remover um item descontinuado do catálogo de produtos em estoque sem comprometer a integridade dos relatórios históricos de auditoria.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Na tela <strong>Produtos em Estoque</strong>, clique no botão amarelo de lápis (<code>✎ Editar produto</code>) do item que deseja descontinuar.</li>
            <li>Na tela <strong>Gerenciar Produto</strong>, localize o botão vermelho <strong>Excluir Produto</strong> no canto inferior esquerdo do formulário principal.</li>
            <li>Clique em <strong>Excluir Produto</strong> e confirme a caixa de diálogo do navegador (<em>"Tem certeza que deseja excluir este produto?"</em>).</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Como Funciona a Exclusão Lógica (Soft Delete)</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li>O produto excluído é removido imediatamente da listagem de <strong>Produtos em Estoque</strong>, impedindo novas entradas ou saídas acidentais;</li>
            <li>Contudo, o registro permanece arquivado internamente no banco de dados (<em>Soft Delete</em>), garantindo que todas as movimentações passadas desse produto continuem aparecendo com seu nome original na tela de <strong>Histórico Geral (<code>/historico</code>)</strong>.</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-exclusao_soft_delete.png',
                'caption' => '1. Catálogo de produtos após a exclusão lógica (Soft Delete) do item, com Toast de confirmação.',
                'badge' => 'Produto Excluído'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-auditoria_produto_excluido.png',
                'caption' => '2. Histórico Geral preservando integralmente o nome e os lançamentos do produto excluído.',
                'badge' => 'Histórico Preservado'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-produtos', 'page' => 'edicao-e-historico-individual']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Edição e Histórico Individual</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios']) }}" class="text-brand-yellow hover:underline">Próxima Pasta: 06. Gestão de Funcionários &rarr;</a>
    </div>
@endsection
