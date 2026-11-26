@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Auditoria Avançada por Produto, Funcionário Responsável ou Observação
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 04-historico-e-auditoria &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Histórico Geral (<code>/historico</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como utilizar o campo de busca textual do Histórico Geral para auditar todas as ações de um funcionário específico, rastrear uma nota fiscal ou consultar o histórico de produtos ativos e excluídos.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 As 3 Formas de Pesquisa na Auditoria</h2>
        <p class="text-sm text-white/90 mb-3">
            No campo <strong>"Produto, responsável ou nota..."</strong> no topo da tela de Histórico, digite o termo desejado e clique em <strong>Filtrar</strong>:
        </p>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>
                <strong>Busca por Produto (Inclusive Excluídos):</strong>
                Digite o nome do produto (ex: <code>Cadeira Ergonomica</code>). O SGE buscará todas as movimentações daquele item, <strong>mesmo que ele já tenha sido excluído do catálogo de produtos</strong>.
            </li>
            <li>
                <strong>Busca por Funcionário Responsável:</strong>
                Digite o nome do colaborador (ex: <code>Carlos Gomes</code> ou <code>João Silva</code>) para listar todas as entradas e saídas executadas pela conta dele.
            </li>
            <li>
                <strong>Busca por Observação / Justificativa:</strong>
                Digite qualquer palavra contida na nota (ex: <code>Estoque inicial</code>, <code>Estorno</code> ou o número de uma Nota Fiscal) para localizar a operação correspondente.
            </li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">💡 Dica: Filtros Combinados</h2>
        <p class="text-xs md:text-sm text-white/90 leading-relaxed">
            Você pode preencher o nome de um funcionário no campo de busca <strong>e ao mesmo tempo</strong> selecionar <strong>Apenas Saídas</strong> no filtro ao lado. Ao clicar em <strong>Filtrar</strong>, você verá exclusivamente as retiradas feitas por aquele colaborador.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-busca_observacao.png',
                'caption' => '1. Busca avançada filtrando movimentações pelo termo da observação/nota fiscal (ex: NF 1020).',
                'badge' => 'Busca por Observação'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-auditoria_produto_excluido.png',
                'caption' => '2. Preservação histórica: movimentações de produtos já excluídos do catálogo continuam visíveis na auditoria.',
                'badge' => 'Auditoria Soft Delete'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'historico-e-auditoria', 'page' => 'filtros-por-tipo-movimentacao']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Filtros por Tipo</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-produtos']) }}" class="text-brand-yellow hover:underline">Próxima Pasta: 05. Gestão de Produtos &rarr;</a>
    </div>
@endsection
