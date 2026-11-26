@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Redefinição de Senha Padrão (Mudar@123), Desativação e Exclusão de Conta
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 06-gestao-de-funcionarios &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Gerenciar Funcionário
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como redefinir a senha de um colaborador com dificuldades de acesso e quando optar pela <strong>Desativação de Conta</strong> em vez da <strong>Exclusão Permanente</strong>.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 1. Resetar Senha para o Padrão (<code>Mudar@123</code>)</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-1.5">
            <li>Abra a tela <strong>Gerenciar Funcionário</strong> (ícone de olho <code>👁</code> na lista de funcionários).</li>
            <li>No rodapé esquerdo do formulário, clique no botão amarelo <strong>Resetar Senha (Mudar@123)</strong>.</li>
            <li>Confirme na caixa de diálogo (<em>"Redefinir a senha deste funcionário para Mudar@123?"</em>).</li>
            <li>Informe ao colaborador que sua senha voltou a ser <code>Mudar@123</code>.</li>
        </ol>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 2. Desativar Acesso vs. Excluir Permanentemente</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs md:text-sm">
            <div class="bg-white/5 border border-white/15 rounded-xl p-4">
                <h3 class="font-black text-brand-yellow mb-1">⏸️ Desativar Usuário (Recomendado)</h3>
                <p class="text-white/85 leading-relaxed">
                    Desmarque a opção <strong><code>[ ] Usuário Ativo no Sistema</code></strong> e clique em <strong>Salvar Alterações</strong>. Caso o funcionário esteja logado, sua sessão é derrubada imediatamente e ele não poderá fazer login até ser reativado, preservando seu vínculo nas movimentações passadas.
                </p>
            </div>
            <div class="bg-red-500/10 border border-red-400/30 rounded-xl p-4">
                <h3 class="font-black text-red-300 mb-1">🗑️ Excluir Permanentemente</h3>
                <p class="text-white/85 leading-relaxed">
                    Clique no botão vermelho <strong>Excluir Permanentemente</strong> apenas para cadastros criados por engano. A exclusão remove definitivamente o registro do usuário do banco de dados.
                </p>
            </div>
        </div>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_editar_funcionario-reset_senha_padrao.png',
                'caption' => '1. Confirmação de redefinição de senha do funcionário para o padrão Mudar@123.',
                'badge' => 'Reset de Senha'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_funcionarios-exclusao_sucesso.png',
                'caption' => '2. Confirmação de exclusão permanente de um registro de funcionário.',
                'badge' => 'Exclusão Concluída'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios', 'page' => 'promocao-cargo-e-prefixo']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Promoção de Cargo e Prefixo</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios', 'page' => 'governanca-contas-admin']) }}" class="text-brand-yellow hover:underline">Próximo: Governança de Contas Admin &rarr;</a>
    </div>
@endsection
