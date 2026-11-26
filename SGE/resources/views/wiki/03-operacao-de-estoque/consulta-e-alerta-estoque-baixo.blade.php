@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Pesquisa de Produtos e Identificação do Alerta de Estoque Baixo
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 03-operacao-de-estoque &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Produtos em Estoque (<code>/products</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como localizar rapidamente qualquer item armazenado utilizando a busca multimodal e como identificar produtos que atingiram o nível crítico de reposição.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Na barra lateral esquerda, clique no <strong>2º ícone (Produtos em Estoque)</strong>.</li>
            <li>
                Utilize o campo de pesquisa <strong>"Buscar produto..."</strong> no topo direito para filtrar a tabela. Você pode pesquisar por qualquer um dos 3 critérios abaixo:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong>Nome do Produto:</strong> Ex: <code>Monitor 24</code> ou <code>Cadeira</code>;</li>
                    <li><strong>Marca / Fabricante:</strong> Ex: <code>Dell</code>, <code>Samsung</code> ou <code>MaxOffice</code>;</li>
                    <li><strong>Categoria / Setor:</strong> Ex: <code>TI</code> ou <code>Mobiliario</code>.</li>
                </ul>
            </li>
            <li>Pressione <code>Enter</code> para exibir os resultados (listados em páginas de 15 itens em ordem alfabética).</li>
            <li>
                Verifique o indicador de saldo na primeira coluna (<strong>ESTOQUE</strong>):
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong>Fundo Marrom Claro:</strong> Quantidade normal (acima do estoque mínimo configurado).</li>
                    <li><strong class="text-red-300">Fundo Vermelho Pulsante:</strong> Quantidade igual ou inferior ao estoque mínimo (<code>quantity &lt;= min_quantity</code>). Indica necessidade imediata de reposição.</li>
                </ul>
            </li>
        </ol>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-listagem_geral.png',
                'caption' => '1. Listagem geral do catálogo de produtos em estoque (/products).',
                'badge' => 'Listagem Geral'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-busca_multimodal.png',
                'caption' => '2. Busca multimodal filtrando instantaneamente por marca (ex: Logitech).',
                'badge' => 'Busca Multimodal'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-alerta_estoque_baixo.png',
                'caption' => '3. Alerta vermelho pulsante na coluna ESTOQUE quando o saldo é menor ou igual ao mínimo.',
                'badge' => 'Estoque Crítico'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-teste_sql_injection.png',
                'caption' => '4. Proteção contra SQL Injection na barra de busca (consultas parametrizadas via Eloquent).',
                'badge' => 'Segurança de Busca'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 03</a>
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque', 'page' => 'registrar-entrada-estoque']) }}" class="text-brand-yellow hover:underline">Próximo: Registrar Entrada de Estoque &rarr;</a>
    </div>
@endsection
