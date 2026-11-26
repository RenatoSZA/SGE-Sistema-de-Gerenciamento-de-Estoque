@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Triagem, Análise de Anexos e Conclusão de Chamados de Suporte
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 07-comunicacao-e-suporte &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Central de Suporte (<code>/suporte</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Enquanto funcionários comuns visualizam apenas seus próprios chamados na Central de Suporte, usuários com perfil <strong>Gerente</strong> ou <strong>Admin</strong> visualizam os chamados de toda a equipe e podem concluí-los após o atendimento.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Acesse a <strong>Central de Suporte (<code>?</code>)</strong> na barra lateral esquerda (<code>/suporte</code>).</li>
            <li>Na parte inferior da Coluna Direita, localize a seção <strong>CHAMADOS RECENTES</strong>.</li>
            <li>
                Analise as informações do chamado:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong>Categoria em amarelo:</strong> Ex: <code>[ACESSO]</code>, <code>[ESTOQUE]</code>, <code>[PRODUTO]</code>;</li>
                    <li><strong>Descrição e Solicitante:</strong> Texto relatado seguido do nome do colaborador entre parênteses;</li>
                    <li><strong>Link <code>Ver anexo</code>:</strong> Caso o colaborador tenha anexado um print ou PDF, clique em <strong>Ver anexo</strong> para abrir o arquivo em uma nova aba.</li>
                </ul>
            </li>
            <li>Realize a ação técnica necessária no sistema (ex: resetar a senha do colaborador, cadastrar o produto solicitado ou orientar sobre o estorno de estoque).</li>
            <li>De volta à lista de Chamados Recentes, clique no botão amarelo <strong>Concluir</strong> à direita do chamado atendido.</li>
            <li>O status mudará imediatamente de <strong>Aberto</strong> para <strong>Resolvido</strong>.</li>
        </ol>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_suporte-triagem_gerente.png',
                'caption' => '1. Visão de triagem do Gerente/Admin exibindo os chamados da equipe e o botão "Concluir".',
                'badge' => 'Triagem Gerente'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_suporte-chamado_resolvido.png',
                'caption' => '2. Chamado técnico concluído com status atualizado para "Resolvido" (tag azul).',
                'badge' => 'Chamado Resolvido'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'comunicacao-e-suporte', 'page' => 'publicacao-e-exclusao-avisos']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Publicação e Exclusão de Avisos</a>
        <a href="{{ route('wiki.index') }}" class="text-brand-yellow hover:underline">Voltar ao Início da Wiki SGE &rarr;</a>
    </div>
@endsection
