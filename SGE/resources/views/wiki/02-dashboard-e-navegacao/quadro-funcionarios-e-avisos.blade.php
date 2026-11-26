@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Acompanhamento do Quadro de Horários e Quadro de Avisos
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 02-dashboard-e-navegacao &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Dashboard (Coluna Direita)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            A coluna direita do Dashboard é dividida em dois painéis operacionais: o <strong>Quadro de Funcionários</strong> (no topo) e o <strong>Quadro de Avisos</strong> (na base).
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 1. Quadro de Funcionários</h2>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-2">
            <li><strong>Coluna ATIVO:</strong> Exibe um indicador luminoso circular. <strong class="text-green-300">Verde</strong> indica que a conta do colaborador está ativa; <strong class="text-red-300">Vermelho com borda branca</strong> indica que a conta está inativa.</li>
            <li><strong>Coluna NOME:</strong> Nome completo do colaborador.</li>
            <li><strong>Coluna ENTRADA / SAÍDA:</strong> Exibe o horário previsto de início e término de expediente (ex: <code>08:00 / 18:00</code>).</li>
        </ul>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 2. Quadro de Avisos (Código de Cores)</h2>
        <p class="text-sm text-white/90 mb-2">
            Lista os 5 comunicados mais recentes do sistema, classificados pela cor da barra vertical esquerda:
        </p>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-2">
            <li><strong class="text-blue-300">Borda Azul (Informativo / Info):</strong> Comunicados gerais do dia a dia (ex: chegada de encomendas na área de descarregamento).</li>
            <li><strong class="text-brand-yellow">Borda Amarela (Atenção / Warning):</strong> Alertas importantes da gerência ou <strong>avisos gerados automaticamente pelo SGE</strong> quando um produto atinge seu estoque mínimo após uma saída.</li>
            <li><strong class="text-red-300">Borda Vermelha (Urgente / Danger):</strong> Ocorrências críticas que exigem ação imediata da equipe.</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-alerta_automatico_estoque_baixo.png',
                'caption' => '1. Quadro de Avisos exibindo alerta automático de estoque baixo gerado após uma saída.',
                'badge' => 'Alerta Automático'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-aviso_urgente_publicado.png',
                'caption' => '2. Quadro de Funcionários (horários e status) e aviso Urgente (borda vermelha) publicado.',
                'badge' => 'Quadro de Avisos'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'dashboard-e-navegacao', 'page' => 'monitor-entradas-e-saidas']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Monitor de Entradas e Saídas</a>
        <a href="{{ route('wiki.index', ['folder' => 'operacao-de-estoque']) }}" class="text-brand-yellow hover:underline">Próxima Pasta: 03. Operação de Estoque &rarr;</a>
    </div>
@endsection
