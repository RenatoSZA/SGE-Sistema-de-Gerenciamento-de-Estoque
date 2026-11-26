@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                📊 Navegação e Monitoramento no Dashboard — Visão Geral
            </h1>
            <span class="bg-green-500/20 text-green-300 border border-green-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Público-Alvo: Todos os Usuários
            </span>
        </div>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm">
                Orientações para operação da interface em tela única e leitura dos indicadores do painel inicial
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-1.5">
                Menu Lateral &bull; Entradas e Saídas Recentes &bull; Quadro de Horários &bull; Quadro de Avisos
            </p>
        </div>
    </div>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed mb-2">
            O SGE foi projetado com arquitetura visual de <strong>Tela Única (Single Page Layout)</strong>: o cabeçalho superior e a barra lateral esquerda permanecem sempre fixos, enquanto cada módulo utiliza barras de rolagem internas nos cartões centrais.
        </p>
        <p class="text-sm text-white/80 leading-relaxed">
            Logo após o login, o <strong>Dashboard</strong> apresenta em uma única vista as últimas movimentações do almoxarifado, o status de atividade da equipe e os avisos prioritários do turno.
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

    <section class="mb-4">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Visão Geral do Dashboard por Perfil</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-visao_geral_gerente.png',
                'caption' => 'Visão geral do Dashboard autenticado como Gerente/Admin (com botão de Funcionários e postagem de avisos).',
                'badge' => 'Visão Gerente'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-visao_funcionario_rbac.png',
                'caption' => 'Visão do Dashboard autenticado como Funcionário (interface enxuta sem controles administrativos).',
                'badge' => 'Visão Funcionário'
            ])
        </div>
    </section>
@endsection
