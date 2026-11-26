@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                📄 Governança de Contas de Administrador e Travas Hierárquicas
            </h1>
            <span class="bg-purple-500/20 text-purple-200 border border-purple-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Exclusivo Admin
            </span>
        </div>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 06-gestao-de-funcionarios &bull; <strong>Perfil Necessário:</strong> Administrador (<code>A</code>) &bull; <strong>Tela:</strong> Módulo de Funcionários
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Regras de governança e proteção hierárquica aplicadas pelo SGE para impedir escalação de privilégios e proteger contas de nível <strong>Administrador (<code>A</code>)</strong>.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🛡️ Travas de Segurança Implementadas</h2>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-2.5">
            <li>
                <strong>Bloqueio de Alçada de Gerentes sobre Administradores:</strong>
                Usuários com perfil <code>Gerente</code> (Matrícula <code>G</code>) podem gerenciar funcionários comuns e outros gerentes, mas <strong>são bloqueados pelo sistema</strong> de:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li>Criar novos usuários com nível <code>Admin</code>;</li>
                    <li>Promover qualquer usuário para o nível <code>Admin</code>;</li>
                    <li>Editar dados, desativar conta, redefinir senha ou excluir um usuário <code>Admin</code> (na tabela de funcionários, a coluna <code>AÇÕES</code> exibe apenas <code>-</code> para gerentes diante de contas Admin).</li>
                </ul>
            </li>
            <li>
                <strong>Trava Contra Autoexclusão:</strong>
                Por segurança operacional, nenhum Administrador ou Gerente pode excluir seu próprio usuário logado. O botão <em>Excluir Permanentemente</em> é ocultado quando você visualiza seu próprio registro.
            </li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_cadastro_funcionario-bloqueio_gerente_criar_admin.png',
                'caption' => '1. Bloqueio hierárquico impedindo que um Gerente cadastre ou promova usuários ao nível Admin.',
                'badge' => 'Proteção Hierárquica'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_editar_funcionario-trava_autoexclusao.png',
                'caption' => '2. Trava contra autoexclusão: o botão "Excluir Permanentemente" é ocultado ao editar a própria conta.',
                'badge' => 'Anti-Autoexclusão'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios', 'page' => 'reset-senha-e-desativacao']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Reset de Senha e Desativação</a>
        <a href="{{ route('wiki.index', ['folder' => 'comunicacao-e-suporte']) }}" class="text-brand-yellow hover:underline">Próxima Pasta: 07. Comunicação e Suporte &rarr;</a>
    </div>
@endsection
