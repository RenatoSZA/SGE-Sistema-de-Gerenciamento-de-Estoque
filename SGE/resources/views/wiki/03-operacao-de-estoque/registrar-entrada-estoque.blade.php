@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Como Registrar uma Entrada de Estoque (+ Adicionar)
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 03-operacao-de-estoque &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Produtos em Estoque &gt; Modal Ajustar Estoque
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Procedimento padrão para registrar o recebimento de mercadorias de fornecedores, reposições de lote ou devoluções de itens ao almoxarifado.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Acesse a tela <strong>Produtos em Estoque</strong> (2º ícone da barra lateral).</li>
            <li>Localize o produto que recebeu novas unidades.</li>
            <li>Na coluna <strong>AÇÕES</strong> (à direita da linha do produto), clique no botão <strong>Ajustar Estoque (ícone de duas setas verticais <code>⇅</code>)</strong>.</li>
            <li>
                Na janela modal <strong>AJUSTAR ESTOQUE</strong> que será aberta:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1.5">
                    <li>Confira o nome do produto em amarelo e o <strong>Saldo atual em estoque</strong> exibido logo abaixo;</li>
                    <li>No campo <strong>Tipo de Movimentação</strong>, selecione a opção <strong><code>Entrada (+ Adicionar)</code></strong>;</li>
                    <li>No campo <strong>Quantidade</strong>, digite o número inteiro de unidades recebidas (valor mínimo: <code>1</code>);</li>
                    <li>No campo <strong>Observação / Justificativa (Opcional)</strong>, registre a referência da operação (ex: <em>"NF 1045 - Entrega Fornecedor Dell"</em> ou <em>"Devolução setor TI"</em>).</li>
                </ul>
            </li>
            <li>Clique no botão amarelo <strong>Confirmar Ajuste</strong>.</li>
        </ol>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">✅ O que Acontece Após Confirmar</h2>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-1">
            <li>O saldo do produto é acrescido imediatamente na tabela;</li>
            <li>Uma notificação verde <em>"Estoque ajustado com sucesso!"</em> aparece no canto inferior direito;</li>
            <li>O sistema grava automaticamente o registro de auditoria no <strong>Histórico Geral</strong> e no painel de <strong>Entradas e Saídas Recentes</strong> do Dashboard com data, hora e o seu nome de usuário.</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-modal_entrada_estoque.png',
                'caption' => '1. Preenchimento do modal Ajustar Estoque com Entrada (+ Adicionar), quantidade 5 e observação.',
                'badge' => 'Modal de Entrada'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-entrada_registrada.png',
                'caption' => '2. Saldo atualizado imediatamente para 15 unidades e Toast verde de confirmação.',
                'badge' => 'Entrada Confirmada'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque', 'page' => 'consulta-e-alerta-estoque-baixo']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Pesquisa e Alerta de Estoque Baixo</a>
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque', 'page' => 'registrar-saida-estoque']) }}" class="text-brand-yellow hover:underline">Próximo: Registrar Saída de Estoque &rarr;</a>
    </div>
@endsection
