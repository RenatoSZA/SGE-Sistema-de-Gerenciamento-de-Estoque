@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Primeiro Acesso e Troca Obrigatória da Senha Padrão (Mudar@123)
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 01-acesso-e-conta &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Perfil &gt; Alterar Senha
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Ao ser cadastrado no SGE (ou após solicitar um reset de senha à gerência), todo colaborador recebe a senha inicial padrão <code>Mudar@123</code>. Este tutorial orienta como alterá-la para uma senha pessoal segura.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Realize o login no SGE utilizando sua matrícula e a senha inicial <code>Mudar@123</code>.</li>
            <li>Na barra lateral esquerda, clique no <strong>1º ícone (Perfil e Configurações — ícone de usuário)</strong>.</li>
            <li>No topo da área central, clique no botão de aba <strong>Alterar Senha</strong>.</li>
            <li>No campo <strong>Senha Atual</strong>, digite <code>Mudar@123</code> (ou sua senha atual caso já a tenha trocado antes).</li>
            <li>No campo <strong>Nova Senha</strong>, digite sua nova senha pessoal (mínimo de 8 caracteres).</li>
            <li>No campo <strong>Confirmar Nova Senha</strong>, digite exatamente a mesma nova senha.</li>
            <li>Clique no botão amarelo <strong>Salvar Nova Senha</strong> e aguarde o aviso verde <em>"Senha atualizada com sucesso."</em></li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Informações Importantes</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li><strong>Responsabilidade de Auditoria:</strong> Não opere o estoque mantendo a senha padrão <code>Mudar@123</code>, pois qualquer entrada ou saída feita na sua conta ficará registrada sob o seu nome no Histórico Geral.</li>
            <li>Caso digite a Senha Atual incorretamente, o sistema limpará os campos por segurança e solicitará o preenchimento novamente.</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_configuracoes-alterar_senha.png',
                'caption' => 'Tela de Segurança da Conta (/settings/password) para substituição da senha padrão Mudar@123.',
                'badge' => 'Alterar Senha'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta', 'page' => 'login-por-matricula']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Login por Matrícula</a>
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta', 'page' => 'atualizacao-perfil']) }}" class="text-brand-yellow hover:underline">Próximo: Atualização de Perfil &rarr;</a>
    </div>
@endsection
