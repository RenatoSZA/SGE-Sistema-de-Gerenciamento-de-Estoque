@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Alteração de Nível de Acesso, Escala de Horário e Atualização de Matrícula
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 06-gestao-de-funcionarios &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Gerenciar Funcionário (<code>/employees/{id}/edit</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como editar dados contratuais, horários de expediente e nível de acesso de um funcionário, compreendendo como o SGE atualiza automaticamente o prefixo da matrícula quando há mudança de cargo.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Acesse a lista de <strong>Funcionários</strong> (<code>/employees</code>). Você pode buscar pelo Nome, Matrícula ou CPF na barra superior.</li>
            <li>Na coluna <strong>AÇÕES</strong>, clique no <strong>botão com ícone de olho (<code>👁 Gerenciar funcionário</code>)</strong>.</li>
            <li>Modifique os campos desejados (<em>Nome</em>, <em>CPF</em>, <em>E-mail</em>, <em>Departamento</em>, <em>Nível de Acesso</em> ou <em>Horário de Entrada / Saída</em>).</li>
            <li>Clique no botão amarelo <strong>Salvar Alterações</strong>.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Mudança Automática de Prefixo na Matrícula</h2>
        <p class="text-xs md:text-sm text-white/90 leading-relaxed">
            Se você promover um colaborador (por exemplo, alterando o Nível de Acesso de <code>Funcionário</code> para <code>Gerente</code>), o SGE <strong>atualizará automaticamente a letra inicial da matrícula dele</strong> (de <code>F2026...</code> para <code>G2026...</code>). Caso o número final já pertença a outro gerente, o sistema atribuirá automaticamente o próximo número sequencial livre. Lembre-se de informar a nova matrícula ao colaborador promovido!
        </p>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_editar_funcionario-promocao_gerente.png',
                'caption' => '1. Alteração do Nível de Acesso do colaborador de Funcionário para Gerente.',
                'badge' => 'Promoção de Cargo'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_funcionarios-prefixo_atualizado_pos_promocao.png',
                'caption' => '2. Prefixo da matrícula atualizado automaticamente de F20260006 para G20260006.',
                'badge' => 'Prefixo Atualizado'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios', 'page' => 'cadastro-e-matricula-automatica']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Cadastro e Matrícula Automática</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios', 'page' => 'reset-senha-e-desativacao']) }}" class="text-brand-yellow hover:underline">Próximo: Reset de Senha e Desativação &rarr;</a>
    </div>
@endsection
