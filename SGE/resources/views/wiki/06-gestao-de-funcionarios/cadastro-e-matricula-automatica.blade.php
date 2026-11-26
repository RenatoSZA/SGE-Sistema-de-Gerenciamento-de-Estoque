@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Cadastro de Funcionários, Validação de CPF e Geração Automática de Matrícula
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 06-gestao-de-funcionarios &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Novo Funcionário (<code>/employees/create</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como cadastrar um novo colaborador no SGE e entender o algoritmo de validação de CPF, geração automática de matrícula e senha inicial.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Clique no <strong>4º ícone (Gerenciar Funcionários)</strong> na barra lateral esquerda (<code>/employees</code>).</li>
            <li>No canto superior direito, clique no botão amarelo <strong>+ Novo Funcionário</strong>.</li>
            <li>
                Preencha os dados obrigatórios:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1.5">
                    <li><strong>Nome Completo:</strong> Nome completo do funcionário;</li>
                    <li><strong>CPF:</strong> Digite os 11 dígitos numéricos (a máscara <code>000.000.000-00</code> é aplicada automaticamente). O sistema valida os dígitos verificadores oficiais do CPF e impede cadastros duplicados;</li>
                    <li><strong>E-mail Profissional:</strong> Endereço de e-mail único do colaborador;</li>
                    <li><strong>Departamento:</strong> Setor de atuação (ex: <code>Operações</code>, <code>Logística</code>, <code>TI</code>);</li>
                    <li><strong>Nível de Acesso:</strong> Escolha entre <code>Funcionário</code>, <code>Gerente</code> ou <code>Administrador</code> (a opção <em>Administrador</em> só aparece se você estiver logado como <code>Admin</code>);</li>
                    <li><strong>Horário de Entrada e Horário de Saída:</strong> Escala de turno que aparecerá no Dashboard (padrão: <code>07:00</code> às <code>17:00</code>).</li>
                </ul>
            </li>
            <li>Clique em <strong>Cadastrar Funcionário</strong>.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚙️ Regra da Matrícula Inteligente e Senha Inicial</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li><strong>Matrícula Automática:</strong> Você não precisa digitar a matrícula. O SGE verifica o cargo selecionado (<code>F</code>, <code>G</code> ou <code>A</code>), concatena com o ano corrente (ex: <code>2026</code>) e soma <code>+1</code> ao último sequencial daquele cargo (ex: <code>F20260006</code>).</li>
            <li><strong>Notificação na Tela:</strong> Ao concluir o cadastro, uma notificação verde informará o código gerado: <em>"Funcionário cadastrado com sucesso! Matrícula: F20260006"</em>.</li>
            <li><strong>Senha Padrão:</strong> A senha inicial criada para o colaborador é sempre <strong><code>Mudar@123</code></strong>.</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_funcionarios-listagem_geral.png',
                'caption' => '1. Tela de listagem de funcionários (/employees) com botão "+ Novo Funcionário".',
                'badge' => 'Listagem Equipe'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_cadastro_funcionario-preenchimento.png',
                'caption' => '2. Preenchimento do formulário de Novo Funcionário com máscara automática de CPF e horários.',
                'badge' => 'Novo Funcionário'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_funcionarios-cadastro_sucesso_matricula_automatica.png',
                'caption' => '3. Confirmação do cadastro com exibição da matrícula gerada automaticamente (ex: F20260006).',
                'badge' => 'Matrícula Gerada'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_cadastro_funcionario-erro_cpf_invalido.png',
                'caption' => '4. Bloqueio automático pela regra algorítmica de validação de CPF quando informado CPF inválido.',
                'badge' => 'Validação de CPF'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 06</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-funcionarios', 'page' => 'promocao-cargo-e-prefixo']) }}" class="text-brand-yellow hover:underline">Próximo: Promoção de Cargo e Prefixo &rarr;</a>
    </div>
@endsection
