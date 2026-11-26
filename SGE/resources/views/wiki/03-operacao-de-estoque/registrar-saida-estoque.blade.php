@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Como Registrar uma Saída de Estoque (- Remover) e Travas de Saldo
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 03-operacao-de-estoque &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Produtos em Estoque &gt; Modal Ajustar Estoque
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Procedimento para registrar a retirada, consumo interno, expedição ou baixa de mercadorias, compreendendo as travas contra saldo negativo e o disparo automático de avisos de reposição.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Acesse <strong>Produtos em Estoque</strong> (<code>/products</code>) e localize o item que será retirado.</li>
            <li>Clique no botão <strong>Ajustar Estoque (<code>⇅</code>)</strong> na coluna <code>AÇÕES</code>.</li>
            <li>No campo <strong>Tipo de Movimentação</strong>, selecione a opção <strong><code>Saída (- Remover)</code></strong>.</li>
            <li>No campo <strong>Quantidade</strong>, digite a quantidade que está saindo do estoque (observando o <em>Saldo atual em estoque</em> informado no topo do modal).</li>
            <li>No campo <strong>Observação / Justificativa</strong>, informe o motivo ou setor solicitante (ex: <em>"Alocação para Sala de Reunião 02"</em>).</li>
            <li>Clique em <strong>Confirmar Ajuste</strong>.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Travas e Gatilhos Automáticos na Saída</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-2">
            <li>
                <strong>Bloqueio contra Estoque Insuficiente:</strong> O SGE impede que qualquer produto fique com saldo negativo. Se o saldo atual for de <code>5</code> unidades e você tentar registrar uma saída de <code>6</code> unidades, a operação será recusada com o alerta vermelho: <em>"Estoque insuficiente para esta saída."</em>
            </li>
            <li>
                <strong>Geração Automática de Alerta no Dashboard:</strong> Sempre que uma saída faz com que o saldo restante do produto fique <strong>menor ou igual ao seu Estoque Mínimo</strong> (<code>quantity &lt;= min_quantity</code>), o SGE publica automaticamente um aviso amarelo no <strong>Quadro de Avisos do Dashboard</strong>: <em>"Produto [Nome] está com estoque baixo ([X] un)."</em>
            </li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-erro_estoque_insuficiente.png',
                'caption' => '1. Trava de segurança bloqueando tentativa de saída maior que o saldo disponível.',
                'badge' => 'Estoque Insuficiente'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-alerta_estoque_baixo.png',
                'caption' => '2. Produto marcado com badge vermelho após saída que deixou o saldo abaixo do mínimo.',
                'badge' => 'Badge Crítico'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-alerta_automatico_estoque_baixo.png',
                'caption' => '3. Alerta amarelo disparado automaticamente no Quadro de Avisos do Dashboard.',
                'badge' => 'Aviso Automático'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque', 'page' => 'registrar-entrada-estoque']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Registrar Entrada de Estoque</a>
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque', 'page' => 'estorno-e-correcao-lancamento']) }}" class="text-brand-yellow hover:underline">Próximo: Estorno e Correção de Lançamento &rarr;</a>
    </div>
@endsection
