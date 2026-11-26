@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Guia da Interface em Tela Única, Menu Lateral e Notificações
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 02-dashboard-e-navegacao &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Layout Global SGE
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Conhecer os ícones de navegação da barra lateral esquerda, o atalho de retorno ao Dashboard e o funcionamento das notificações flutuantes (<em>Toasts</em>).
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Mapa de Navegação do Sistema</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li><strong>Logotipo Superior (<code>SGE</code>):</strong> Clicar sobre o título <strong>SGE</strong> no cabeçalho marrom superior leva você imediatamente de volta ao <strong>Dashboard Principal</strong> a partir de qualquer tela.</li>
            <li><strong>1º Ícone (Perfil e Configurações):</strong> Acessa a edição do seu Nome/E-mail e a aba de Alterar Senha.</li>
            <li><strong>2º Ícone (Produtos em Estoque):</strong> Abre o catálogo completo de itens, barra de busca e botão de ajuste rápido de entrada/saída.</li>
            <li><strong>3º Ícone (Histórico de Movimentações):</strong> Abre o relatório completo de auditoria de todas as entradas e saídas.</li>
            <li><strong>4º Ícone (Gerenciar Funcionários — <em>Apenas Gerentes e Admins</em>):</strong> Abre o cadastro e controle de colaboradores e matrículas.</li>
            <li><strong>5º Ícone (Central de Suporte — <code>?</code>):</strong> Abre o formulário de chamados técnicos e Dúvidas Frequentes (FAQ).</li>
            <li><strong>6º Ícone (Tutoriais / Wiki SGE — <code>📖</code>):</strong> Abre esta central de manuais e procedimentos capacitativos.</li>
            <li><strong>Último Ícone (Sair — Botão Vermelho):</strong> Encerra sua sessão com segurança e retorna à tela de login.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Notificações Flutuantes (Toasts)</h2>
        <p class="text-xs md:text-sm text-white/90 leading-relaxed">
            Sempre que você realiza uma operação (como ajustar um estoque, cadastrar um item ou publicar um aviso), o SGE exibe um card flutuante no <strong>canto inferior direito</strong> da tela por 4 segundos: <strong>Verde</strong> para operações concluídas com sucesso e <strong>Vermelho</strong> para alertas ou bloqueios de validação.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-visao_geral_gerente.png',
                'caption' => '1. Interface em tela única na visão de Gerente/Admin (barra lateral completa).',
                'badge' => 'Layout Gerente'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-visao_funcionario_rbac.png',
                'caption' => '2. Interface adaptada por RBAC para Funcionário (sem o ícone de Gestão de Funcionários).',
                'badge' => 'Layout Funcionário'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_dashboard-bloqueio_rbac_rota_restrita.png',
                'caption' => '3. Exemplo de Toast vermelho no canto inferior direito bloqueando acesso de Funcionário a rota restrita (/employees).',
                'badge' => 'Toast de Bloqueio RBAC'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'dashboard-e-navegacao']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 02</a>
        <a href="{{ route('wiki.index', ['folder' => 'dashboard-e-navegacao', 'page' => 'monitor-entradas-e-saidas']) }}" class="text-brand-yellow hover:underline">Próximo: Monitor de Entradas e Saídas &rarr;</a>
    </div>
@endsection
