@extends('wiki.components.layout')

@section('wiki_content')
    <div class="mb-6">
        <h1 id="wiki-article-title" class="text-2xl md:text-3xl font-black text-brand-yellow">
            📄 Cadastro de Novo Produto, Estoque Mínimo e Saldo Inicial
        </h1>
        <p class="text-white/75 text-xs md:text-sm mt-2">
            <strong>Pasta:</strong> 05-gestao-de-produtos &bull; <strong>Perfil Necessário:</strong> Gerente / Admin &bull; <strong>Tela:</strong> Novo Produto (<code>/products/create</code>)
        </p>
    </div>

    <hr class="border-white/10 my-5">

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-2">📌 Visão Geral</h2>
        <p class="text-sm text-white/90 leading-relaxed">
            Como cadastrar um novo produto no catálogo do SGE, configurar seu limite de alerta de estoque baixo e registrar o saldo inicial de abertura.
        </p>
    </section>

    <section class="mb-6">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🧭 Procedimento Passo a Passo</h2>
        <ol class="list-decimal pl-6 text-sm text-white/90 space-y-2.5">
            <li>Acesse a tela <strong>Produtos em Estoque</strong> (2º ícone da barra lateral).</li>
            <li>Clique no botão amarelo <strong>+ Novo Produto</strong> no canto superior direito (visível apenas para Gerentes e Administradores).</li>
            <li>
                Preencha os campos do formulário:
                <ul class="list-disc pl-5 mt-1 text-xs text-white/80 space-y-1.5">
                    <li><strong>Nome do Produto:</strong> Nome descritivo e padronizado do item (ex: <code>Teclado Mecânico ABNT2</code>);</li>
                    <li><strong>Categoria:</strong> Setor ou família do produto (ex: <code>TI</code>, <code>Mobiliário</code>, <code>Limpeza</code>);</li>
                    <li><strong>Marca:</strong> Fabricante do produto (ex: <code>Logitech</code>);</li>
                    <li><strong>Estoque Mínimo (Alerta):</strong> Quantidade mínima de segurança (valor padrão: <code>5</code>). Sempre que o saldo cair para este valor ou menos, o item ficará vermelho pulsante;</li>
                    <li><strong>Estoque Inicial (Opcional):</strong> Quantidade física já disponível no momento do cadastro (padrão: <code>0</code>).</li>
                </ul>
            </li>
            <li>Clique no botão amarelo <strong>Criar Produto</strong>.</li>
        </ol>
    </section>

    <section class="mb-6 bg-yellow-500/10 border-l-4 border-brand-yellow rounded-r-xl p-4">
        <h2 class="text-base font-black text-brand-yellow mb-2">⚠️ Registro Automático de Estoque Inicial</h2>
        <p class="text-xs md:text-sm text-white/90 leading-relaxed">
            Se você informar um <strong>Estoque Inicial maior que 0</strong> (por exemplo, <code>20</code> unidades), o SGE criará automaticamente um lançamento de <strong>ENTRADA (<code>+20</code>)</strong> no histórico de movimentações com a observação automática: <em>"Estoque inicial no cadastro"</em>, vinculado ao seu usuário.
        </p>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-black text-brand-yellow mb-3">🖼️ Demonstração Visual na Tela</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @include('wiki.components.print-figure', [
                'file' => 'tela_cadastro_produto-preenchimento.png',
                'caption' => '1. Preenchimento do formulário de Novo Produto (/products/create) com estoque mínimo e inicial.',
                'badge' => 'Preenchimento'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_produtos-produto_cadastrado.png',
                'caption' => '2. Produto recém-cadastrado listado no catálogo com Toast verde de confirmação.',
                'badge' => 'Produto Criado'
            ])
            @include('wiki.components.print-figure', [
                'file' => 'tela_cadastro_produto-validacao_negativo.png',
                'caption' => '3. Trava de validação impedindo o cadastro de quantidades negativas.',
                'badge' => 'Trava Anti-Negativo'
            ])
        </div>
    </section>

    <div class="flex justify-between items-center pt-4 border-t border-white/10 text-xs font-bold">
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-produtos']) }}" class="text-brand-yellow hover:underline">&larr; Voltar para a Pasta 05</a>
        <a href="{{ route('wiki.index', ['folder' => 'gestao-de-produtos', 'page' => 'edicao-e-historico-individual']) }}" class="text-brand-yellow hover:underline">Próximo: Edição e Histórico Individual &rarr;</a>
    </div>
@endsection
