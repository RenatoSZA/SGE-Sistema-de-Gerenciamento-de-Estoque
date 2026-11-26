<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WikiController extends Controller
{
    public static function catalog(): array
    {
        return [
            'acesso-e-conta' => [
                'dir' => '01-acesso-e-conta',
                'number' => '01',
                'icon' => '🔐',
                'title' => 'Acesso ao Sistema e Segurança da Conta',
                'short_title' => '01. Acesso e Conta',
                'role' => 'Todos',
                'description' => 'Procedimentos para primeiro acesso, autenticação por matrícula (F, G e A), troca da senha padrão e recuperação de acesso.',
                'pages' => [
                    'login-por-matricula' => [
                        'title' => 'Como Realizar o Login por Matrícula (F, G e A)',
                        'role' => 'Todos',
                        'summary' => 'Autenticação com matrícula institucional, visualização de senha e regras de bloqueio por tentativas.',
                    ],
                    'primeiro-acesso-troca-senha' => [
                        'title' => 'Primeiro Acesso e Troca Obrigatória da Senha Padrão (Mudar@123)',
                        'role' => 'Todos',
                        'summary' => 'Passo a passo para substituir a senha temporária Mudar@123 logo no primeiro login.',
                    ],
                    'atualizacao-perfil' => [
                        'title' => 'Atualização de Nome e E-mail Corporativo no Perfil',
                        'role' => 'Todos',
                        'summary' => 'Como manter seus dados cadastrais e e-mail de recuperação atualizados.',
                    ],
                    'recuperacao-de-senha' => [
                        'title' => 'Recuperação de Acesso e Redefinição de Senha por E-mail',
                        'role' => 'Todos',
                        'summary' => 'Fluxo de recuperação via link de e-mail ou solicitação de reset presencial à gerência.',
                    ],
                ],
            ],
            'dashboard-e-navegacao' => [
                'dir' => '02-dashboard-e-navegacao',
                'number' => '02',
                'icon' => '📊',
                'title' => 'Navegação e Monitoramento no Dashboard',
                'short_title' => '02. Dashboard e Navegação',
                'role' => 'Todos',
                'description' => 'Orientações sobre a interface em tela única, barra lateral de atalhos e leitura dos indicadores em tempo real.',
                'pages' => [
                    'interface-e-menu-lateral' => [
                        'title' => 'Guia da Interface em Tela Única, Menu Lateral e Notificações',
                        'role' => 'Todos',
                        'summary' => 'Mapa completo dos ícones da barra lateral, atalhos de teclado e notificações flutuantes (Toasts).',
                    ],
                    'monitor-entradas-e-saidas' => [
                        'title' => 'Leitura do Painel de Entradas e Saídas Recentes',
                        'role' => 'Todos',
                        'summary' => 'Como interpretar as pílulas verdes (Entradas) e vermelhas (Saídas) das últimas 8 movimentações.',
                    ],
                    'quadro-funcionarios-e-avisos' => [
                        'title' => 'Acompanhamento do Quadro de Horários e Quadro de Avisos',
                        'role' => 'Todos',
                        'summary' => 'Verificação de status ativo/inativo da equipe, turnos e cores de prioridade dos comunicados.',
                    ],
                ],
            ],
            'operacao-de-estoque' => [
                'dir' => '03-operacao-de-estoque',
                'number' => '03',
                'icon' => '📦',
                'title' => 'Operação de Estoque (Consultas, Entradas e Saídas)',
                'short_title' => '03. Operação de Estoque',
                'role' => 'Todos',
                'description' => 'Guias práticos para a rotina diária de conferência de saldo, alertas de estoque crítico, entradas, baixas e estornos.',
                'pages' => [
                    'consulta-e-alerta-estoque-baixo' => [
                        'title' => 'Pesquisa de Produtos e Identificação do Alerta de Estoque Baixo',
                        'role' => 'Todos',
                        'summary' => 'Busca multimodal por nome, marca ou setor e leitura do alerta vermelho pulsante de estoque crítico.',
                    ],
                    'registrar-entrada-estoque' => [
                        'title' => 'Como Registrar uma Entrada de Estoque (+ Adicionar)',
                        'role' => 'Todos',
                        'summary' => 'Procedimento para adicionar unidades recebidas de fornecedores ou devoluções via modal rápido.',
                    ],
                    'registrar-saida-estoque' => [
                        'title' => 'Como Registrar uma Saída de Estoque (- Remover) e Travas de Saldo',
                        'role' => 'Todos',
                        'summary' => 'Procedimento de retirada, bloqueio contra saldo negativo e disparo automático de alerta no Dashboard.',
                    ],
                    'estorno-e-correcao-lancamento' => [
                        'title' => 'Procedimento para Correção de Lançamentos Incorretos (Movimentação Inversa)',
                        'role' => 'Todos',
                        'summary' => 'Como corrigir quantidades ou tipos lançados por engano respeitando a auditoria imutável.',
                    ],
                ],
            ],
            'historico-e-auditoria' => [
                'dir' => '04-historico-e-auditoria',
                'number' => '04',
                'icon' => '🔄',
                'title' => 'Histórico Geral e Auditoria de Movimentações',
                'short_title' => '04. Histórico e Auditoria',
                'role' => 'Todos',
                'description' => 'Procedimentos para rastreabilidade completa de todas as entradas e saídas realizadas no almoxarifado.',
                'pages' => [
                    'filtros-por-tipo-movimentacao' => [
                        'title' => 'Consulta e Filtragem de Movimentações por Tipo (Entradas / Saídas)',
                        'role' => 'Todos',
                        'summary' => 'Como isolar apenas entradas ou apenas saídas na linha do tempo geral do estoque.',
                    ],
                    'busca-por-produto-responsavel-nota' => [
                        'title' => 'Auditoria Avançada por Produto, Funcionário Responsável ou Observação',
                        'role' => 'Todos',
                        'summary' => 'Como rastrear movimentações de um operador, nota fiscal ou item (inclusive produtos já excluídos).',
                    ],
                ],
            ],
            'gestao-de-produtos' => [
                'dir' => '05-gestao-de-produtos',
                'number' => '05',
                'icon' => '🗂️',
                'title' => 'Gestão do Catálogo de Produtos',
                'short_title' => '05. Gestão de Produtos',
                'role' => 'Gerente / Admin',
                'description' => 'Manuais de administração do catálogo, configuração de estoque mínimo, saldo inicial e exclusão segura.',
                'pages' => [
                    'cadastro-produto-estoque-inicial' => [
                        'title' => 'Cadastro de Novo Produto, Estoque Mínimo e Saldo Inicial',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como cadastrar itens no catálogo já gerando automaticamente a movimentação de estoque inicial.',
                    ],
                    'edicao-e-historico-individual' => [
                        'title' => 'Edição de Produto, Ajuste Manual e Auditoria do Histórico Individual',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como recalibrar o estoque mínimo, editar dados cadastrais e auditar as últimas 20 movimentações do item.',
                    ],
                    'exclusao-segura-soft-delete' => [
                        'title' => 'Exclusão Segura de Produtos e Preservação de Histórico',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como descontinuar um produto do catálogo ativo mantendo seu histórico passado íntegro (Soft Delete).',
                    ],
                ],
            ],
            'gestao-de-funcionarios' => [
                'dir' => '06-gestao-de-funcionarios',
                'number' => '06',
                'icon' => '👥',
                'title' => 'Gestão de Pessoas e Controle de Acessos',
                'short_title' => '06. Gestão de Funcionários',
                'role' => 'Gerente / Admin',
                'description' => 'Procedimentos para admissão, geração automática de matrícula, escalas de horário, promoções e bloqueio de acesso.',
                'pages' => [
                    'cadastro-e-matricula-automatica' => [
                        'title' => 'Cadastro de Funcionários, Validação de CPF e Geração Automática de Matrícula',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como o SGE valida o CPF, gera automaticamente a matrícula (F, G ou A) e define a senha inicial Mudar@123.',
                    ],
                    'promocao-cargo-e-prefixo' => [
                        'title' => 'Alteração de Nível de Acesso, Escala de Horário e Atualização de Matrícula',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Edição de jornada de trabalho e atualização automática do prefixo da matrícula em promoções.',
                    ],
                    'reset-senha-e-desativacao' => [
                        'title' => 'Redefinição de Senha Padrão (Mudar@123), Desativação e Exclusão de Conta',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como socorrer colaboradores com reset de senha ou encerrar imediatamente a sessão de contas desativadas.',
                    ],
                    'governanca-contas-admin' => [
                        'title' => 'Governança de Contas de Administrador e Travas Hierárquicas',
                        'role' => 'Exclusivo Admin',
                        'summary' => 'Regras de proteção hierárquica entre Gerentes e Administradores e trava contra autoexclusão.',
                    ],
                ],
            ],
            'comunicacao-e-suporte' => [
                'dir' => '07-comunicacao-e-suporte',
                'number' => '07',
                'icon' => '🛠️',
                'title' => 'Comunicação Interna e Central de Suporte',
                'short_title' => '07. Comunicação e Suporte',
                'role' => 'Todos',
                'description' => 'Manuais de utilização do FAQ, abertura de chamados técnicos com anexo, gestão do Quadro de Avisos e atendimento.',
                'pages' => [
                    'abertura-chamado-com-anexo' => [
                        'title' => 'Como Consultar o FAQ e Abrir um Chamado Técnico com Anexo',
                        'role' => 'Todos',
                        'summary' => 'Passo a passo para consultar dúvidas frequentes e enviar chamados com prints ou PDFs de até 5 MB.',
                    ],
                    'publicacao-e-exclusao-avisos' => [
                        'title' => 'Publicação e Limpeza de Comunicados no Quadro de Avisos',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como postar avisos Info, Atenção e Urgente no Dashboard e remover alertas já resolvidos.',
                    ],
                    'triagem-e-conclusao-chamados' => [
                        'title' => 'Triagem, Análise de Anexos e Conclusão de Chamados de Suporte',
                        'role' => 'Gerente / Admin',
                        'summary' => 'Como inspecionar anexos enviados pela equipe e marcar chamados técnicos como Resolvidos.',
                    ],
                ],
            ],
        ];
    }

    public function show(?string $folder = null, ?string $page = null)
    {
        $catalog = self::catalog();

        if ($folder === null) {
            return view('wiki.index', [
                'catalog' => $catalog,
                'currentFolderKey' => null,
                'currentPageKey' => null,
                'currentFolder' => null,
                'currentPage' => null,
            ]);
        }

        // Allow accessing either by slug ('acesso-e-conta') or by folder dir ('01-acesso-e-conta')
        if (!isset($catalog[$folder])) {
            foreach ($catalog as $slug => $meta) {
                if ($meta['dir'] === $folder) {
                    $folder = $slug;
                    break;
                }
            }
        }

        if (!isset($catalog[$folder])) {
            abort(404);
        }

        $currentFolder = $catalog[$folder];

        if ($page === null) {
            $viewPath = "wiki.{$currentFolder['dir']}.index";
            return view($viewPath, [
                'catalog' => $catalog,
                'currentFolderKey' => $folder,
                'currentPageKey' => null,
                'currentFolder' => $currentFolder,
                'currentPage' => null,
            ]);
        }

        if (!isset($currentFolder['pages'][$page])) {
            abort(404);
        }

        $currentPage = $currentFolder['pages'][$page];
        $viewPath = "wiki.{$currentFolder['dir']}.{$page}";

        return view($viewPath, [
            'catalog' => $catalog,
            'currentFolderKey' => $folder,
            'currentPageKey' => $page,
            'currentFolder' => $currentFolder,
            'currentPage' => $currentPage,
        ]);
    }
}
