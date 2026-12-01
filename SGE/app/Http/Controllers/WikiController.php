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

    public static function normalizeText(string $text): string
    {
        $lower = mb_strtolower($text, 'UTF-8');

        return strtr($lower, [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n', 'ý' => 'y', 'ÿ' => 'y',
        ]);
    }

    public static function tokenize(string $query): array
    {
        $normalized = trim(self::normalizeText($query));
        if ($normalized === '') {
            return [];
        }

        $tokens = preg_split('/\s+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_unique($tokens));
    }

    public static function extractViewText(string $dir, string $page): string
    {
        $filePath = resource_path("views/wiki/{$dir}/{$page}.blade.php");
        if (!is_file($filePath)) {
            return '';
        }

        $raw = (string) file_get_contents($filePath);

        // Extract captions and badges from @include('wiki.components.print-figure', [...])
        $extraStrings = [];
        if (preg_match_all("/'(?:caption|badge)'\s*=>\s*'([^']*)'/u", $raw, $matches)) {
            $extraStrings = $matches[1];
        }

        // Remove Blade comments, directives, and echo tags
        $cleaned = preg_replace('/\{\{--.*?--\}\}/s', ' ', $raw);
        $cleaned = preg_replace('/@php.*?@endphp/s', ' ', (string) $cleaned);
        $cleaned = preg_replace('/@include\s*\(.*?\)\s*/s', ' ', (string) $cleaned);
        $cleaned = preg_replace('/@[a-zA-Z_]+(?:\s*\([^\n]*\))?/u', ' ', (string) $cleaned);
        $cleaned = preg_replace('/\{\{.*?\}\}|\{!!.*?!!\}/s', ' ', (string) $cleaned);

        // Add spaces around HTML tags before stripping so words don't concatenate
        $cleaned = preg_replace('/<[^>]+>/', ' ', (string) $cleaned);
        $cleaned = html_entity_decode((string) $cleaned, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if (!empty($extraStrings)) {
            $cleaned .= ' ' . implode(' ', $extraStrings);
        }

        return trim((string) preg_replace('/\s+/u', ' ', $cleaned));
    }

    public static function extractSnippet(string $plainText, array $tokens, int $maxLength = 190): string
    {
        if ($plainText === '') {
            return '';
        }

        $normalizedBody = self::normalizeText($plainText);
        $bestPos = null;

        foreach ($tokens as $token) {
            $pos = mb_strpos($normalizedBody, $token, 0, 'UTF-8');
            if ($pos !== false && ($bestPos === null || $pos < $bestPos)) {
                $bestPos = $pos;
            }
        }

        $totalLength = mb_strlen($plainText, 'UTF-8');

        if ($bestPos === null) {
            $snippet = mb_substr($plainText, 0, $maxLength, 'UTF-8');
            return $totalLength > $maxLength ? rtrim($snippet) . '…' : $snippet;
        }

        $start = max(0, $bestPos - 65);
        $snippet = mb_substr($plainText, $start, $maxLength, 'UTF-8');

        // Align snippet boundaries to word edges when trimmed
        if ($start > 0) {
            $firstSpace = mb_strpos($snippet, ' ', 0, 'UTF-8');
            if ($firstSpace !== false && $firstSpace < 25) {
                $snippet = mb_substr($snippet, $firstSpace + 1, null, 'UTF-8');
            }
            $snippet = '…' . ltrim($snippet);
        }

        if ($start + $maxLength < $totalLength) {
            $lastSpace = mb_strrpos($snippet, ' ', 0, 'UTF-8');
            if ($lastSpace !== false && $lastSpace > mb_strlen($snippet, 'UTF-8') - 25) {
                $snippet = mb_substr($snippet, 0, $lastSpace, 'UTF-8');
            }
            $snippet = rtrim($snippet) . '…';
        }

        return $snippet;
    }

    public static function highlightText(string $text, string $query): string
    {
        $tokens = self::tokenize($query);
        if ($text === '' || empty($tokens)) {
            return e($text);
        }

        // Sort longest tokens first to prefer longer matches
        usort($tokens, fn (string $a, string $b) => mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8'));

        $normalized = self::normalizeText($text);
        $textLen = mb_strlen($text, 'UTF-8');

        // Guard against any rare length mismatch between original and normalized strings
        if (mb_strlen($normalized, 'UTF-8') !== $textLen) {
            return e($text);
        }

        $ranges = [];
        foreach ($tokens as $token) {
            $tokenLen = mb_strlen($token, 'UTF-8');
            if ($tokenLen === 0) {
                continue;
            }
            $offset = 0;
            while (($pos = mb_strpos($normalized, $token, $offset, 'UTF-8')) !== false) {
                $ranges[] = [$pos, $pos + $tokenLen];
                $offset = $pos + $tokenLen;
            }
        }

        if (empty($ranges)) {
            return e($text);
        }

        // Merge overlapping/adjacent ranges
        usort($ranges, fn (array $a, array $b) => $a[0] <=> $b[0]);
        $merged = [];
        foreach ($ranges as $range) {
            if (empty($merged) || $range[0] > $merged[count($merged) - 1][1]) {
                $merged[] = $range;
            } else {
                $merged[count($merged) - 1][1] = max($merged[count($merged) - 1][1], $range[1]);
            }
        }

        $result = '';
        $cursor = 0;
        foreach ($merged as [$start, $end]) {
            if ($start > $cursor) {
                $result .= e(mb_substr($text, $cursor, $start - $cursor, 'UTF-8'));
            }
            $matchedPart = mb_substr($text, $start, $end - $start, 'UTF-8');
            $result .= '<mark class="bg-brand-yellow/30 text-brand-yellow font-bold px-0.5 rounded">' . e($matchedPart) . '</mark>';
            $cursor = $end;
        }

        if ($cursor < $textLen) {
            $result .= e(mb_substr($text, $cursor, $textLen - $cursor, 'UTF-8'));
        }

        return $result;
    }

    public static function search(string $query, ?string $roleFilter = null): array
    {
        $tokens = self::tokenize($query);
        $normalizedPhrase = trim(self::normalizeText($query));

        if (empty($tokens)) {
            return ['folders' => [], 'articles' => []];
        }

        $catalog = self::catalog();
        $matchingFolders = [];
        $matchingArticles = [];

        foreach ($catalog as $folderSlug => $folderMeta) {
            $folderTitleNorm = self::normalizeText($folderMeta['title'] . ' ' . $folderMeta['short_title']);
            $folderDescNorm = self::normalizeText($folderMeta['description'] . ' ' . $folderMeta['role'] . ' ' . $folderMeta['dir'] . ' ' . $folderSlug);
            $folderHaystack = $folderTitleNorm . ' ' . $folderDescNorm;

            $folderMatchesAll = true;
            foreach ($tokens as $token) {
                if (!str_contains($folderHaystack, $token)) {
                    $folderMatchesAll = false;
                    break;
                }
            }

            if ($folderMatchesAll && ($roleFilter === null || $roleFilter === '' || $folderMeta['role'] === $roleFilter)) {
                $score = 0;
                if (str_contains($folderTitleNorm, $normalizedPhrase)) {
                    $score += 80;
                }
                if (str_contains($folderDescNorm, $normalizedPhrase)) {
                    $score += 40;
                }
                foreach ($tokens as $token) {
                    if (str_contains($folderTitleNorm, $token)) {
                        $score += 25;
                    }
                    if (str_contains($folderDescNorm, $token)) {
                        $score += 10;
                    }
                }

                $matchingFolders[] = [
                    'slug' => $folderSlug,
                    'meta' => $folderMeta,
                    'score' => $score,
                ];
            }

            foreach ($folderMeta['pages'] as $pageSlug => $pageMeta) {
                if ($roleFilter !== null && $roleFilter !== '' && $pageMeta['role'] !== $roleFilter) {
                    continue;
                }

                $bodyPlain = self::extractViewText($folderMeta['dir'], $pageSlug);
                $titleNorm = self::normalizeText($pageMeta['title']);
                $summaryNorm = self::normalizeText($pageMeta['summary']);
                $metaNorm = self::normalizeText($pageSlug . ' ' . $pageMeta['role']);
                $bodyNorm = self::normalizeText($bodyPlain);

                $haystack = $titleNorm . ' ' . $summaryNorm . ' ' . $metaNorm . ' ' . $folderHaystack . ' ' . $bodyNorm;

                $matchesAll = true;
                foreach ($tokens as $token) {
                    if (!str_contains($haystack, $token)) {
                        $matchesAll = false;
                        break;
                    }
                }

                if (!$matchesAll) {
                    continue;
                }

                $score = 0;
                if (str_contains($titleNorm, $normalizedPhrase)) {
                    $score += 100;
                }
                if (str_contains($summaryNorm, $normalizedPhrase)) {
                    $score += 60;
                }
                if (str_contains($bodyNorm, $normalizedPhrase)) {
                    $score += 30;
                }

                $matchedInBody = false;
                foreach ($tokens as $token) {
                    if (str_contains($titleNorm, $token)) {
                        $score += 30;
                    }
                    if (str_contains($summaryNorm, $token)) {
                        $score += 15;
                    }
                    if (str_contains($folderHaystack, $token)) {
                        $score += 10;
                    }
                    if (str_contains($bodyNorm, $token)) {
                        $score += 5;
                        $matchedInBody = true;
                    }
                }

                $matchingArticles[] = [
                    'folderSlug' => $folderSlug,
                    'folderMeta' => $folderMeta,
                    'pageSlug' => $pageSlug,
                    'pageMeta' => $pageMeta,
                    'snippet' => $matchedInBody ? self::extractSnippet($bodyPlain, $tokens) : '',
                    'score' => $score,
                ];
            }
        }

        usort($matchingFolders, fn (array $a, array $b) => $b['score'] <=> $a['score']);
        usort($matchingArticles, fn (array $a, array $b) => $b['score'] <=> $a['score']);

        return [
            'folders' => $matchingFolders,
            'articles' => $matchingArticles,
        ];
    }

    public static function sidebarSearchIndex(array $catalog): array
    {
        $index = [
            'folders' => [],
            'pages' => [],
        ];

        foreach ($catalog as $folderSlug => $folderMeta) {
            $index['folders'][$folderSlug] = self::normalizeText(
                $folderMeta['title'] . ' ' . $folderMeta['short_title'] . ' ' . $folderMeta['description'] . ' ' . $folderMeta['role'] . ' ' . $folderMeta['dir'] . ' ' . $folderSlug
            );

            foreach ($folderMeta['pages'] as $pageSlug => $pageMeta) {
                $bodyPlain = self::extractViewText($folderMeta['dir'], $pageSlug);
                $index['pages']["{$folderSlug}/{$pageSlug}"] = self::normalizeText(
                    $pageMeta['title'] . ' ' . $pageMeta['summary'] . ' ' . $pageMeta['role'] . ' ' . $pageSlug . ' ' . $bodyPlain
                );
            }
        }

        return $index;
    }

    public function show(Request $request, ?string $folder = null, ?string $page = null)
    {
        $catalog = self::catalog();
        $sidebarSearchIndex = self::sidebarSearchIndex($catalog);
        $searchQuery = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', ''));

        if ($folder === null) {
            $searchResults = $searchQuery !== ''
                ? self::search($searchQuery, $roleFilter !== '' ? $roleFilter : null)
                : null;

            return view('wiki.index', [
                'catalog' => $catalog,
                'sidebarSearchIndex' => $sidebarSearchIndex,
                'searchQuery' => $searchQuery,
                'roleFilter' => $roleFilter,
                'searchResults' => $searchResults,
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
                'sidebarSearchIndex' => $sidebarSearchIndex,
                'searchQuery' => $searchQuery,
                'roleFilter' => $roleFilter,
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
            'sidebarSearchIndex' => $sidebarSearchIndex,
            'searchQuery' => $searchQuery,
            'roleFilter' => $roleFilter,
            'currentFolderKey' => $folder,
            'currentPageKey' => $page,
            'currentFolder' => $currentFolder,
            'currentPage' => $currentPage,
        ]);
    }
}
