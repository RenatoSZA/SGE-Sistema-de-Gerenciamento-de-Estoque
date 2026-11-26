@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Como Consultar o FAQ e Abrir um Chamado Técnico com Anexo
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 07-comunicacao-e-suporte &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Central de Suporte (<code>/suporte</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como consultar respostas rápidas nas Dúvidas Frequentes (FAQ) e registrar um chamado técnico acompanhado de imagens ou documentos comprobatórios.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Clique no <strong>ícone de Suporte (<code>?</code>)</strong> na barra lateral esquerda (<code>/suporte</code>).</li>
            <li>Na <strong>Coluna Direita (DÚVIDAS FREQUENTES - FAQ)</strong>, clique sobre qualquer pergunta para expandir imediatamente a resposta.</li>
            <li>
                Caso precise abrir um chamado técnico, utilize o formulário <strong>PRECISA DE AJUDA?</strong> na Coluna Esquerda:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1.5">
                    <li><strong>Assunto / Problema:</strong> Escolha entre <em>Dificuldade em acessar a conta</em>, <em>Erro ao registrar entrada/saída</em>, <em>Problema com cadastro de produto</em>, <em>Relatar lentidão no sistema</em> ou <em>Outros...</em>;</li>
                    <li><strong>Descrição detalhada:</strong> Explique o problema ocorrido (até 2.000 caracteres), informando códigos de produtos ou mensagens exibidas;</li>
                    <li><strong>Anexo (Opcional):</strong> Clique na área pontilhada para selecionar um print de tela ou documento nos formatos <code>JPG</code>, <code>JPEG</code>, <code>PNG</code> ou <code>PDF</code> (tamanho máximo de <strong>5 MB</strong>).</li>
                </ul>
            </li>
            <li>Clique no botão amarelo <strong>Enviar Chamado</strong>.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">📋 Acompanhamento de Status</h2>
        <p class="text-xs md:text-sm text-white/90 leading-relaxed">
            Logo abaixo do FAQ, na seção <strong>Chamados Recentes</strong>, você pode acompanhar os seus chamados abertos: a tag verde <strong><code>Aberto</code></strong> indica que a solicitação aguarda atendimento, e a tag azul <strong><code>Resolvido</code></strong> indica que um Gerente ou Administrador já concluiu sua solicitação.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_suporte-visao_geral_faq.png',
                'caption' => '1. Visão geral da Central de Suporte e perguntas expansíveis do FAQ.',
                'badge' => 'FAQ e Suporte'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_suporte-preenchimento_chamado.png',
                'caption' => '2. Preenchimento do formulário de chamado com assunto, descrição e anexo.',
                'badge' => 'Abrir Chamado'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_suporte-chamado_registrado.png',
                'caption' => '3. Chamado registrado e listado em Chamados Recentes com status "Aberto".',
                'badge' => 'Chamado Aberto'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'comunicacao-e-suporte']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 07</a>
        <a href="{{ route('wiki.index', ['folder' => 'comunicacao-e-suporte', 'page' => 'publicacao-e-exclusao-avisos']) }}" class="text-brand-yellow hover:underline">Próximo: Publicação e Exclusão de Avisos &rarr;</a>
    </div>
@endsection
