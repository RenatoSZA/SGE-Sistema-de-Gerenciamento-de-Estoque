@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
                👥 Gestão de Pessoas e Acessos — Procedimentos e Manuais
            </h1>
            <span class="bg-blue-500/20 text-blue-200 border border-blue-400/40 text-xs font-bold px-3 py-1 rounded-full">
                Público-Alvo: Gerente e Admin
            </span>
        </div>
        <div class="mt-4 bg-white/5 border border-white/10 rounded-2xl p-4 text-center">
            <h2 class="text-white font-bold text-sm">
                Orientações para admissão de colaboradores, geração automática de matrículas, escalas de horário e controle de permissões
            </h2>
            <p class="text-brand-yellow text-xs font-black tracking-wider uppercase mt-1.5">
                Admissão &bull; Matrícula Inteligente &bull; Validação de CPF &bull; Reset de Senha &bull; Governança RBAC
            </p>
        </div>
    </div>

    <hr class="border-white/10 my-6">

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed mb-2">
            O módulo <strong>Funcionários</strong> (<code>/employees</code>) permite aos <strong>Gerentes</strong> e <strong>Administradores</strong> controlar toda a equipe cadastrada no SGE, incluindo pesquisa por Nome, Matrícula ou CPF, definição de horários de turno e bloqueio imediato de acesso.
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
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm md:text-base font-black text-brand-yellow group-hover:underline">
                                📄 {{ $pageMeta['title'] }}
                            </h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $pageMeta['role'] === 'Exclusivo Admin' ? 'bg-purple-500/20 text-purple-200 border-purple-400/40' : 'bg-blue-500/20 text-blue-200 border-blue-400/40' }}">
                                {{ $pageMeta['role'] }}
                            </span>
                        </div>
                        <p class="text-xs text-white/80 mt-1">{{ $pageMeta['summary'] }}</p>
                    </div>
                    <span class="text-brand-yellow font-black text-sm shrink-0">&rarr;</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mb-4">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Visão Rápida da Gestão de Funcionários</h2>
        <div class="grid grid-cols-1 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_funcionarios-listagem_geral.png',
                'caption' => 'Listagem geral de funcionários (/employees) com status ativo/inativo, avatar de iniciais, matrícula, departamento e nível de acesso.',
                'badge' => 'Módulo Funcionários'
            ])
        </div>
    </section>
@endsection
