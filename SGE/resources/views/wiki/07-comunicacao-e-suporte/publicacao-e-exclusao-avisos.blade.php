@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Publicação e Limpeza de Comunicados no Quadro de Avisos
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 07-comunicacao-e-suporte &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Dashboard &gt; Quadro de Avisos
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como publicar comunicados de turno para toda a equipe diretamente no Dashboard e remover avisos antigos ou alertas de estoque baixo já repostos.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 1. Como Publicar um Novo Aviso</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2">
            <li>Acesse o <strong>Dashboard</strong> (<code>/dashboard</code>) e localize o painel <strong>QUADRO DE AVISOS</strong> no canto inferior direito.</li>
            <li>No formulário rápido localizado na base do card, digite o texto do comunicado no campo <strong>"Novo aviso..."</strong> (até 255 caracteres).</li>
            <li>
                Escolha a prioridade no seletor ao lado:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong><code>Info</code> (Azul):</strong> Avisos informativos gerais;</li>
                    <li><strong><code>Atenção</code> (Amarelo):</strong> Alertas importantes de rotina ou estoque;</li>
                    <li><strong><code>Urgente</code> (Vermelho):</strong> Comunicados críticos.</li>
                </ul>
            </li>
            <li>Clique no botão amarelo <strong>Postar</strong>.</li>
        </ol>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 2. Como Excluir um Aviso (Limpeza)</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2">
            <li>Quando um aviso não for mais necessário (por exemplo, após você já ter feito a entrada de reposição de um produto que estava com aviso de estoque baixo), passe o mouse sobre a linha do aviso no Dashboard.</li>
            <li>Clique no botão <strong><code>✕</code> (Excluir aviso)</strong> no canto direito da mensagem e confirme na janela do navegador.</li>
        </ol>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-criacao_aviso_info.png',
                'caption' => '1. Preenchimento de novo comunicado no formulário rápido do Quadro de Avisos.',
                'badge' => 'Criar Aviso'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-aviso_urgente_publicado.png',
                'caption' => '2. Aviso de prioridade Urgente (borda vermelha) publicado no Dashboard.',
                'badge' => 'Aviso Publicado'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-exclusao_aviso.png',
                'caption' => '3. Remoção de aviso pelo botão "X" com Toast verde de confirmação.',
                'badge' => 'Aviso Removido'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'comunicacao-e-suporte', 'page' => 'abertura-chamado-com-anexo']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Abertura de Chamado com Anexo</a>
        <a href="{{ route('wiki.index', ['folder' => 'comunicacao-e-suporte', 'page' => 'triagem-e-conclusao-chamados']) }}" class="text-brand-yellow hover:underline">Próximo: Triagem e Conclusão de Chamados &rarr;</a>
    </div>
@endsection
