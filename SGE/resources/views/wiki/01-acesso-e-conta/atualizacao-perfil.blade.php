@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Atualização de Nome e E-mail Corporativo no Perfil
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 01-acesso-e-conta &bull; <strong>Perfil Necessário:</strong> Todos os Usuários &bull; <strong>Tela:</strong> Perfil &gt; Meu Perfil
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Procedimento para atualização dos dados básicos da conta do colaborador logado (Nome Completo e E-mail Corporativo).
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Clique no <strong>1º ícone (Perfil e Configurações)</strong> na barra lateral esquerda.</li>
            <li>Certifique-se de que a aba <strong>Meu Perfil</strong> esteja selecionada no topo do card.</li>
            <li>No campo <strong>Nome Completo</strong>, ajuste seu nome caso haja necessidade de correção ortográfica.</li>
            <li>No campo <strong>E-mail</strong>, informe seu endereço de e-mail corporativo ativo.</li>
            <li>Clique em <strong>Salvar Alterações</strong>. O sistema exibirá a mensagem verde <em>"Salvo com sucesso."</em> ao lado do botão.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Informações Importantes</h2>
        <ul class="list-disc pl-6 text-xs md:text-sm text-white/90 space-y-1.5">
            <li><strong>E-mail Único:</strong> O sistema não permite que dois funcionários utilizem o mesmo endereço de e-mail.</li>
            <li><strong>Dados Contratuais Restritos:</strong> Informações como <em>CPF</em>, <em>Matrícula</em>, <em>Departamento</em>, <em>Nível de Acesso</em> e <em>Horário de Entrada/Saída</em> são gerenciadas exclusivamente por <strong>Gerentes</strong> e <strong>Administradores</strong> no módulo de Funcionários.</li>
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_configuracoes-perfil_usuario.png',
                'caption' => 'Tela Meu Perfil (/settings/profile) para atualização de Nome Completo e E-mail Corporativo.',
                'badge' => 'Meu Perfil'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta', 'page' => 'primeiro-acesso-troca-senha']) }}" class="text-brand-yellow hover:underline">&larr; Anterior: Primeiro Acesso e Troca de Senha</a>
        <a href="{{ route('wiki.index', ['folder' => 'acesso-e-conta', 'page' => 'recuperacao-de-senha']) }}" class="text-brand-yellow hover:underline">Próximo: Recuperação de Senha &rarr;</a>
    </div>
@endsection
