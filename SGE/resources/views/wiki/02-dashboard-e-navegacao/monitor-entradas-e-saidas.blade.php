@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Leitura do Painel de Entradas e Saídas Recentes
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 02-dashboard-e-navegacao &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Dashboard (Coluna Esquerda)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            A coluna esquerda do Dashboard exibe o painel <strong>ENTRADAS E SAÍDAS RECENTES</strong>, listando automaticamente as <strong>8 últimas movimentações</strong> registradas no estoque em ordem cronológica inversa (da mais recente para a mais antiga).
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Como Interpretar as Pílulas de Movimentação</h2>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-2.5">
            <li>
                <strong class="text-green-300">Pílula Verde com Seta <code>&rarr;</code> e Sinal <code>+</code>:</strong>
                Indica uma <strong>Entrada</strong> de estoque (reposição de fornecedor, devolução ou saldo inicial de cadastro).
            </li>
            <li>
                <strong class="text-red-300">Pílula Vermelha com Seta <code>&larr;</code> e Sinal <code>-</code>:</strong>
                Indica uma <strong>Saída</strong> de estoque (baixa, retirada para uso interno ou expedição).
            </li>
            <li>
                <strong>Estrutura de Colunas da Pílula:</strong>
                <ol class="list-decimal pl-6 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong>1ª Coluna (15%):</strong> Seta direcional + Código único do produto (ex: <code>#1</code>);</li>
                    <li><strong>2ª Coluna (40%):</strong> Nome do produto em letras maiúsculas (ex: <code>CADEIRA ERGONOMICA</code>);</li>
                    <li><strong>3ª Coluna (30%):</strong> Marca e Setor/Categoria separados por barra (ex: <code>MAXOFFICE/MOBILIARIO</code>);</li>
                    <li><strong>4ª Coluna (15%):</strong> Quantidade movimentada precedida de <code>+</code> ou <code>-</code> (ex: <code>+10</code> ou <code>-2</code>).</li>
                </ol>
            </li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-visao_geral_gerente.png',
                'caption' => 'Coluna esquerda do Dashboard exibindo as pílulas verdes (Entradas) e vermelhas (Saídas) mais recentes.',
                'badge' => 'Entradas e Saídas Recentes'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'dashboard-e-navegacao', 'page' => 'interface-e-menu-lateral']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Interface e Menu Lateral</a>
        <a href="{{ route('wiki.index', ['folder' => 'dashboard-e-navegacao', 'page' => 'quadro-funcionarios-e-avisos']) }}" class="text-brand-yellow hover:underline">Próximo: Quadro de Horários e Avisos &rarr;</a>
    </div>
@endsection
