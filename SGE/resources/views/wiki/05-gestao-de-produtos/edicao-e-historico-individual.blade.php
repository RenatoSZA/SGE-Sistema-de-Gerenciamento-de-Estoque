@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Edição de Produto, Ajuste Manual e Auditoria do Histórico Individual
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 05-gestao-de-produtos &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Gerenciar Produto (<code>/products/{id}/edit</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como alterar informações cadastrais de um produto, recalibrar seu estoque mínimo de alerta, realizar ajustes manuais e auditar as últimas 20 movimentações exclusivas daquele item.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Na tabela de <strong>Produtos em Estoque</strong> (<code>/products</code>), localize o item desejado.</li>
            <li>Na coluna <strong>AÇÕES</strong>, clique no <strong>botão amarelo com ícone de lápis (<code>✎ Editar produto</code>)</strong>.</li>
            <li>
                Na <strong>Coluna Esquerda (GERENCIAR PRODUTO #00X)</strong>:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1.5">
                    <li>Para atualizar o cadastro: altere <strong>Nome do Produto</strong>, <strong>Categoria</strong>, <strong>Marca</strong> ou <strong>Estoque Mínimo (Alerta)</strong> e clique em <strong>Salvar Alterações</strong>;</li>
                    <li>Para movimentar o saldo diretamente nesta tela: utilize o bloco inferior <strong>Ajuste Manual de Estoque</strong>, selecionando <code>Adicionar (+)</code> ou <code>Remover (-)</code>, a quantidade, a observação e clicando em <strong>Ajustar</strong>.</li>
                </ul>
            </li>
            <li>
                Na <strong>Coluna Direita (HISTÓRICO DO PRODUTO)</strong>:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li>Visualize as <strong>20 movimentações mais recentes</strong> exclusivas deste item, exibindo cartões verdes (<code>&rarr; ENTRADA</code>) e vermelhos (<code>&larr; SAÍDA</code>), data/hora, justificativa e nome do colaborador responsável.</li>
                </ul>
            </li>
        </ol>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_editar_produto-historico_individual.png',
                'caption' => '1. Tela Gerenciar Produto com formulário à esquerda e Histórico Individual à direita.',
                'badge' => 'Gerenciar Produto'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_editar_produto-salvo.png',
                'caption' => '2. Confirmação de alterações cadastrais e estoque mínimo salvos com sucesso.',
                'badge' => 'Edição Salva'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-produtos', 'page' => 'cadastro-produto-estoque-inicial']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Cadastro de Novo Produto</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-produtos', 'page' => 'exclusao-segura-soft-delete']) }}" class="text-brand-yellow hover:underline">Próximo: Exclusão Segura de Produtos &rarr;</a>
    </div>
@endsection
