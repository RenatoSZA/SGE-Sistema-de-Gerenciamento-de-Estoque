@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Recuperação de Acesso e Redefinição de Senha por E-mail
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 01-acesso-e-conta &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Recuperar Acesso (<code>/forgot-password</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Orientações sobre como recuperar o acesso à conta caso o usuário esqueça sua senha, utilizando o envio de link por e-mail ou o reset rápido junto à gerência.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo (Via E-mail)</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Na tela de <strong>Login</strong>, clique no link amarelo <strong>"Clique aqui para recuperar o acesso."</strong> localizado no rodapé do card.</li>
            <li>Na tela <strong>Recuperar Acesso</strong>, digite seu <strong>Email Cadastrado</strong> no SGE.</li>
            <li>Clique no botão <strong>Enviar Link de Recuperação</strong>.</li>
            <li>Acesse sua caixa de e-mail, abra a mensagem enviada pelo SGE e clique no link de redefinição.</li>
            <li>Na tela <strong>Nova Senha</strong>, preencha os campos <strong>Nova Senha</strong> e <strong>Confirmar Nova Senha</strong> e clique em <strong>Confirmar e Acessar</strong>.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Alternativa Rápida (Reset pela Gerência)</h2>
        <p class="text-xs md:text-sm text-white/90 leading-relaxed">
            Caso você esteja no turno de trabalho e não tenha acesso imediato ao seu e-mail pessoal/corporativo, solicite a qualquer <strong>Gerente</strong> ou <strong>Administrador</strong> que acesse seu cadastro em <em>Funcionários &gt; Gerenciar</em> e clique no botão <strong>Resetar Senha (Mudar@123)</strong>. Sua senha voltará instantaneamente para <code>Mudar@123</code>.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_recuperar_senha-visualizacao.png',
                'caption' => '1. Tela de Recuperar Acesso (/forgot-password) solicitando o e-mail cadastrado.',
                'badge' => 'Recuperar Acesso'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_recuperar_senha-envio_email.png',
                'caption' => '2. Confirmação de envio do link de redefinição de senha para o e-mail informado.',
                'badge' => 'Link Enviado'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta', 'page' => 'atualizacao-perfil']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Atualização de Perfil</a>
        <a href="{{ route('wiki.index', ['folder' => 'dashboard-e-navegacao']) }}" class="text-brand-yellow hover:underline">Próxima Pasta: 02. Dashboard e Navegação &rarr;</a>
    </div>
@endsection
