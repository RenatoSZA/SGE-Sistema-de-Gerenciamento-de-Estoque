@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Como Realizar o Login por Matrícula (F, G e A)
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 01-acesso-e-conta &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Login Inicial (<code>/</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Orientações para autenticar-se na página inicial do SGE utilizando a matrícula institucional e senha cadastrada, bem como compreender as regras de formato e proteção contra tentativas indevidas.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Acesse a tela inicial do sistema (<strong>Login SGE</strong>).</li>
            <li>
                No campo <strong>Matrícula (Ex: F20260001)</strong>, informe seu código institucional composto por:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1">
                    <li><strong>Prefixo de Cargo (1 letra maiúscula):</strong> <code>F</code> (Funcionário), <code>G</code> (Gerente) ou <code>A</code> (Administrador);</li>
                    <li><strong>Ano de Cadastro (4 dígitos):</strong> Ex: <code>2026</code>;</li>
                    <li><strong>Número Sequencial (4 dígitos):</strong> Ex: <code>0001</code>, <code>0002</code>.</li>
                </ul>
            </li>
            <li>No campo <strong>Senha</strong>, digite sua senha de acesso. Você pode clicar no <strong>ícone de olho</strong> à direita do campo para visualizar os caracteres digitados.</li>
            <li>Clique no botão amarelo <strong>Login</strong> para entrar no Dashboard.</li>
        </ol>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">✅ Objetivos do Procedimento</h2>
        <ul class="list-disc pl-6 text-sm text-white/90 space-y-1">
            <li>Garantir acesso rápido e padronizado por matrícula institucional;</li>
            <li>Identificar imediatamente o nível hierárquico do usuário pelo prefixo da matrícula;</li>
            <li>Proteger a sessão contra acessos não autorizados.</li>
        </ul>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Informações Importantes</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li><strong>Validação de Formato:</strong> Caso a matrícula não siga o padrão de 1 letra (<code>F</code>, <code>G</code> ou <code>A</code>) + 8 números, o sistema exibirá a mensagem: <em>"A matrícula deve iniciar com F, G ou A seguido de 8 números"</em>.</li>
            <li><strong>Bloqueio Temporário (Rate Limiting):</strong> Por segurança, após <strong>5 tentativas falhas</strong> consecutivas, o login é bloqueado temporariamente por 60 segundos.</li>
            <li><strong>Contas Inativas:</strong> Se o seu usuário estiver desativado, o login será impedido com a mensagem: <em>"Sua conta está inativa. Entre em contato com o administrador."</em></li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-bloqueio_convidado.png',
                'caption' => '1. Redirecionamento automático para a tela de Login quando não autenticado (Guest Guard).',
                'badge' => 'Proteção de Rota'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-envio.png',
                'caption' => '2. Preenchimento correto de matrícula válida (ex: G20260001) e senha.',
                'badge' => 'Login Válido'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-preenchimento_matricula_invalida.png',
                'caption' => '3. Exemplo de digitação fora do padrão institucional de matrícula.',
                'badge' => 'Entrada Inválida'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-erro_regex_matricula.png',
                'caption' => '4. Alerta de validação Regex exigindo F, G ou A seguido de 8 dígitos numéricos.',
                'badge' => 'Validação Regex'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-bloqueio_conta_inativa.png',
                'caption' => '5. Bloqueio de acesso para usuário com conta desativada (ex: F20260003).',
                'badge' => 'Conta Inativa'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_login-bloqueio_rate_limit.png',
                'caption' => '6. Bloqueio anti-força bruta (Rate Limit) após 5 tentativas falhas seguidas.',
                'badge' => 'Rate Limit (5x)'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 01</a>
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta', 'page' => 'primeiro-acesso-troca-senha']) }}" class="text-brand-yellow hover:underline">Próximo: Primeiro Acesso e Troca de Senha &rarr;</a>
    </div>
@endsection
