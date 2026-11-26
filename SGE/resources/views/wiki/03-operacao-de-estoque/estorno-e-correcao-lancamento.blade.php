@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Procedimento para Correção de Lançamentos Incorretos (Movimentação Inversa)
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 03-operacao-de-estoque &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Produtos em Estoque &gt; Ajustar Estoque
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Por exigência de auditoria e segurança patrimonial, <strong>nenhuma movimentação de estoque pode ser apagada ou editada</strong> após confirmada. Este tutorial ensina como corrigir um erro de digitação realizando uma <strong>Movimentação Inversa (Estorno Justificado)</strong>.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo por Cenário</h2>
        <div class="space-y-4 text-sm text-white/90">
            <div class="bg-white/5 border border-white/15 rounded-xl p-4">
                <h3 class="font-black text-brand-yellow mb-1">Cenário A: Registrei uma ENTRADA maior do que a real</h3>
                <p class="text-xs text-white/80 mb-2">Exemplo: Chegaram <code>5</code> cadeiras, mas você digitou Entrada de <code>50</code> (diferença excedente de <code>45</code>).</p>
                <ol class="list-decimal pl-5 text-xs space-y-1">
                    <li>Clique em <strong>Ajustar Estoque (<code>⇅</code>)</strong> na mesma cadeira;</li>
                    <li>Selecione o tipo inverso: <strong><code>Saída (- Remover)</code></strong>;</li>
                    <li>Informe a diferença a ser descontada: <strong><code>45</code></strong>;</li>
                    <li>Em <strong>Observação</strong>, justifique: <em>"Estorno de correção: entrada anterior digitada 50 em vez de 5"</em> e confirme.</li>
                </ol>
            </div>

            <div class="bg-white/5 border border-white/15 rounded-xl p-4">
                <h3 class="font-black text-brand-yellow mb-1">Cenário B: Registrei uma SAÍDA no produto errado</h3>
                <p class="text-xs text-white/80 mb-2">Exemplo: Você deu saída de <code>2</code> unidades em <em>Monitor 24</em>, mas a saída real era de <em>Notebook Dell</em>.</p>
                <ol class="list-decimal pl-5 text-xs space-y-1">
                    <li>Clique em <strong>Ajustar Estoque (<code>⇅</code>)</strong> em <em>Monitor 24</em>;</li>
                    <li>Selecione <strong><code>Entrada (+ Adicionar)</code></strong> com quantidade <strong><code>2</code></strong>;</li>
                    <li>Em <strong>Observação</strong>, anote: <em>"Estorno: saída lançada por engano neste item"</em> e confirme;</li>
                    <li>Em seguida, realize a saída normal de <code>2</code> unidades no produto correto (<em>Notebook Dell</em>).</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-modal_entrada_estoque.png',
                'caption' => '1. Utilização do modal de Ajuste de Estoque com observação detalhando o motivo do lançamento/estorno.',
                'badge' => 'Lançamento Inverso'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_historico-busca_observacao.png',
                'caption' => '2. Rastreabilidade da justificativa registrada na coluna OBSERVAÇÃO do Histórico Geral.',
                'badge' => 'Auditoria da Nota'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque', 'page' => 'registrar-saida-estoque']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Registrar Saída de Estoque</a>
        <a href="{{ route('wiki.index', ['folder' => 'historico-e-auditoria']) }}" class="text-brand-yellow hover:underline">Próxima Pasta: 04. Histórico e Auditoria &rarr;</a>
    </div>
@endsection
