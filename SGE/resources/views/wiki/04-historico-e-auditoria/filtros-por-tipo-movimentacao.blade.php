@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Consulta e Filtragem de Movimentações por Tipo (Entradas / Saídas)
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 04-historico-e-auditoria &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Histórico Geral (<code>/historico</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como acessar o relatório geral de movimentações, compreender as 6 colunas da tabela de auditoria e isolar apenas entradas ou apenas saídas.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Clique no <strong>3º ícone (Histórico de Movimentações)</strong> na barra lateral esquerda.</li>
            <li>
                No topo direito da tela, utilize o seletor de tipo para definir o escopo da listagem:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong>Todas as Movimentações:</strong> Exibe entradas e saídas juntas em ordem cronológica;</li>
                    <li><strong>Apenas Entradas:</strong> Filtra somente adições de estoque e cadastros com saldo inicial;</li>
                    <li><strong>Apenas Saídas:</strong> Filtra somente baixas e retiradas de mercadorias.</li>
                </ul>
            </li>
            <li>Clique no botão amarelo <strong>Filtrar</strong>.</li>
        </ol>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📊 Estrutura das Colunas do Histórico</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li><strong>DATA/HORA:</strong> Carimbo exato da operação no formato <code>dd/mm/aaaa HH:mm</code>;</li>
            <li><strong>TIPO:</strong> <strong class="text-green-300">&rarr; ENTRADA</strong> (linha com borda verde) ou <strong class="text-red-300">&larr; SAÍDA</strong> (linha com borda vermelha);</li>
            <li><strong>PRODUTO:</strong> Código formatado com 3 dígitos (ex: <code>#001</code>) + Nome do item;</li>
            <li><strong>RESPONSÁVEL:</strong> Nome do usuário que estava autenticado no momento do ajuste (ou <code>Sistema</code> para registros automáticos);</li>
            <li><strong>OBSERVAÇÃO:</strong> Nota fiscal, justificativa ou <code>Estoque inicial no cadastro</code>;</li>
            <li><strong>QTD:</strong> Quantidade alterada com sinal positivo (<code>+</code>) ou negativo (<code>-</code>).</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-listagem_geral.png',
                'caption' => '1. Linha do tempo geral exibindo todas as movimentações (Entradas verdes e Saídas vermelhas).',
                'badge' => 'Todas as Movimentações'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-filtro_saidas.png',
                'caption' => '2. Aplicação do filtro "Apenas Saídas" isolando somente as baixas de estoque.',
                'badge' => 'Filtro Apenas Saídas'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'historico-e-auditoria']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 04</a>
        <a href="{{ route('wiki.index', ['folder' => 'historico-e-auditoria', 'page' => 'busca-por-produto-responsavel-nota']) }}" class="text-brand-yellow hover:underline">Próximo: Auditoria por Produto, Responsável ou Nota &rarr;</a>
    </div>
@endsection
