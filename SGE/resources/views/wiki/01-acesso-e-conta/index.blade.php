@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                🔐 Acesso ao Sistema e Segurança da Conta — Visão Geral
            </h1>
            <span class="bg-green-500/20 text-green-300 border border-green-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Público-Alvo: Todos os Usuários
            </span>
        </div>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm">
                Orientações para autenticação por matrícula, primeiro acesso, atualização de perfil e recuperação de senha
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-1.5">
                Autenticação &bull; Matrícula Institucional &bull; Senha Padrão &bull; Segurança de Sessão
            </p>
        </div>
    </div>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed mb-2">
            Esta pasta reúne todos os tutoriais referentes ao controle de acesso e gerenciamento de credenciais individuais no <strong>SGE</strong>.
        </p>
        <p class="text-sm text-white/80 leading-relaxed">
            Diferente de sistemas convencionais baseados em e-mail, o SGE utiliza uma <strong>Matrícula Institucional Padronizada</strong> vinculada ao nível hierárquico do colaborador (<code>F</code> para Funcionário, <code>G</code> para Gerente e <code>A</code> para Administrador).
        </p>
    </section>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-4">📚 Tutoriais Disponíveis nesta Pasta</h2>
        <div class="flex flex-col gap-3">
            @foreach($currentFolder['pages'] as $pageSlug => $pageMeta)
                <a href="{{ route('wiki.index', ['folder' => $currentFolderKey, 'page' => $pageSlug]) }}"
                   class="bg-white/5 hover:bg-white/10 border border-white/15 hover:border-brand-yellow rounded-2xl p-4 transition-all flex items-start justify-between gap-4 group">
                    <div>
                        <h3 class="text-sm md:text-base font-black text-brand-yellow group-hover:underline">
                            📄 {{ $pageMeta['title'] }}
                        </h3>
                        <p class="text-xs text-white/80 mt-1">{{ $pageMeta['summary'] }}</p>
                    </div>
                    <span class="text-brand-yellow font-black text-sm shrink-0">&rarr;</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Visão Rápida do Módulo</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-envio.png',
                'caption' => 'Tela de login institucional do SGE com autenticação por Matrícula.',
                'badge' => 'Login (/)'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_configuracoes-perfil_usuario.png',
                'caption' => 'Painel de configurações de conta e segurança do usuário logado.',
                'badge' => 'Configurações'
            ])
        </div>
    </section>

    <section class="bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Informações Importantes</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1">
            <li>Nunca compartilhe sua matrícula e senha com terceiros — todas as movimentações de estoque registram automaticamente o usuário logado;</li>
            <li>No primeiro acesso, substitua imediatamente a senha inicial <code>Mudar@123</code>;</li>
            <li>Mantenha seu e-mail profissional atualizado na aba <em>Meu Perfil</em> para garantir o recebimento de links de recuperação.</li>
        </ul>
    </section>
@endsection
