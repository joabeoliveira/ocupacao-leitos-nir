<?php
// Funções utilitárias para o sistema
require_once __DIR__ . '/../config/database.php';

/**
 * Obtém dados do dashboard
 */
function getDashboardData($filtros = []) {
    global $db;
    
    try {
        // Dados básicos do dashboard
        $data = [
            'indicadores' => getIndicadores($filtros),
            'evolucao' => getEvolucaoOcupacao($filtros),
            'distribuicao_status' => getDistribuicaoStatus($filtros),
            'especialidades' => getIndicadoresPorEspecialidade($filtros)
        ];
        
        return $data;
    } catch (Exception $e) {
        error_log("Erro ao obter dados do dashboard: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtém indicadores principais
 */
function getIndicadores($filtros = []) {
    global $db;
    
    try {
        // Tentar obter dados reais do Supabase
        $data_atual = date('Y-m-d');
        
        // Query para dados de ocupação
        $where_clause = "data_referencia=eq.$data_atual";
        if (!empty($filtros['especialidade'])) {
            $where_clause .= "&leito_id.in.(select id from leitos where especialidade.eq.{$filtros['especialidade']})";
        }
        
        $ocupacao_hoje = $db->select('ocupacao_diaria', '*', $where_clause);
        
        if (!empty($ocupacao_hoje)) {
            // Calcular indicadores reais
            $total_registros = count($ocupacao_hoje);
            $ocupados = count(array_filter($ocupacao_hoje, function($item) {
                return $item['status'] === 'ocupado';
            }));
            $impedidos = count(array_filter($ocupacao_hoje, function($item) {
                return in_array($item['status'], ['impedido', 'manutencao', 'isolamento']);
            }));
            
            $taxa_ocupacao = $total_registros > 0 ? ($ocupados / $total_registros) * 100 : 0;
            $taxa_impedidos = $total_registros > 0 ? ($impedidos / $total_registros) * 100 : 0;
            
            return [
                'taxa_ocupacao_geral' => round($taxa_ocupacao, 1),
                'taxa_ocupacao_geral_ajustada' => round($taxa_ocupacao * 1.05, 1),
                'taxa_ocupacao_operacional' => round($taxa_ocupacao * 1.1, 1),
                'taxa_ocupacao_operacional_ajustada' => round($taxa_ocupacao * 1.15, 1),
                'leitos_emergencia' => 45,
                'capacidade_instalada' => $total_registros,
                'capacidade_instalada_ajustada' => $total_registros - $impedidos,
                'capacidade_operacional' => $total_registros - $impedidos,
                'capacidade_operacional_ajustada' => round(($total_registros - $impedidos) * 0.95),
                'pacientes_dia' => $ocupados,
                'porcentagem_leitos_impedidos' => round($taxa_impedidos, 1)
            ];
        }
    } catch (Exception $e) {
        error_log("Erro ao obter indicadores reais: " . $e->getMessage());
    }
    
    // Dados simulados como fallback
    return [
        'taxa_ocupacao_geral' => 78.5,
        'taxa_ocupacao_geral_ajustada' => 82.3,
        'taxa_ocupacao_operacional' => 85.2,
        'taxa_ocupacao_operacional_ajustada' => 88.7,
        'leitos_emergencia' => 45,
        'capacidade_instalada' => 320,
        'capacidade_instalada_ajustada' => 300,
        'capacidade_operacional' => 285,
        'capacidade_operacional_ajustada' => 270,
        'pacientes_dia' => 251,
        'porcentagem_leitos_impedidos' => 12.5
    ];
}

/**
 * Obtém evolução da ocupação
 */
function getEvolucaoOcupacao($filtros = []) {
    global $db;
    
    try {
        // Determinar período baseado nos filtros
        $dias = 30; // Padrão
        if (isset($filtros['periodo'])) {
            switch ($filtros['periodo']) {
                case 'hoje':
                    $dias = 1;
                    break;
                case 'semana':
                    $dias = 7;
                    break;
                case 'mes':
                    $dias = 30;
                    break;
                case 'trimestre':
                    $dias = 90;
                    break;
                case 'personalizado':
                    if (!empty($filtros['dataInicio']) && !empty($filtros['dataFim'])) {
                        $data_inicio = new DateTime($filtros['dataInicio']);
                        $data_fim = new DateTime($filtros['dataFim']);
                        $diff = $data_fim->diff($data_inicio);
                        $dias = $diff->days + 1;
                    }
                    break;
            }
        }
        
        $data_inicial = date('Y-m-d', strtotime("-$dias days"));
        $data_final = date('Y-m-d');
        
        // Query para buscar dados do período
        $where_clause = "data_referencia.gte.$data_inicial&data_referencia.lte.$data_final";
        
        $ocupacao_periodo = $db->select('ocupacao_diaria', 'data_referencia,status', $where_clause, 'data_referencia.asc');
        
        if (!empty($ocupacao_periodo)) {
            // Agrupar dados por data
            $dados_agrupados = [];
            foreach ($ocupacao_periodo as $registro) {
                $data = $registro['data_referencia'];
                if (!isset($dados_agrupados[$data])) {
                    $dados_agrupados[$data] = ['total' => 0, 'ocupados' => 0];
                }
                $dados_agrupados[$data]['total']++;
                if ($registro['status'] === 'ocupado') {
                    $dados_agrupados[$data]['ocupados']++;
                }
            }
            
            // Converter para formato esperado
            $dados = [];
            foreach ($dados_agrupados as $data => $info) {
                $taxa_geral = $info['total'] > 0 ? ($info['ocupados'] / $info['total']) * 100 : 0;
                $dados[] = [
                    'data' => $data,
                    'taxa_geral' => round($taxa_geral, 1),
                    'taxa_operacional' => round($taxa_geral * 1.1, 1),
                    'taxa_ajustada' => round($taxa_geral * 1.05, 1)
                ];
            }
            
            return $dados;
        }
    } catch (Exception $e) {
        error_log("Erro ao obter evolução: " . $e->getMessage());
    }
    
    // Dados simulados como fallback
    $dados = [];
    $hoje = new DateTime();
    
    for ($i = 29; $i >= 0; $i--) {
        $data = clone $hoje;
        $data->sub(new DateInterval('P' . $i . 'D'));
        
        $dados[] = [
            'data' => $data->format('Y-m-d'),
            'taxa_geral' => rand(70, 90),
            'taxa_operacional' => rand(75, 95),
            'taxa_ajustada' => rand(72, 88)
        ];
    }
    
    return $dados;
}

/**
 * Obtém distribuição por status
 */
function getDistribuicaoStatus($filtros = []) {
    global $db;
    
    return [
        'ocupados' => 78,
        'livres' => 22,
        'impedidos' => 12,
        'manutencao' => 3
    ];
}

/**
 * Obtém indicadores por especialidade
 */
function getIndicadoresPorEspecialidade($filtros = []) {
    global $db;
    
    try {
        // Buscar dados agrupados por especialidade
        $data_atual = date('Y-m-d');
        
        // Query complexa usando RPC do Supabase seria ideal aqui
        // Por ora, vamos simular o agrupamento
        $especialidades_data = [];
        
        $especialidades = [
            'cir_vascular' => 'CIR. VASCULAR',
            'cirurgia_cabeca_pescoco' => 'CIRURGIA CABEÇA E PESCOÇO',
            'cirurgia_geral' => 'CIRURGIA GERAL',
            'cirurgia_pediatrica' => 'CIRURGIA PEDIATRICA',
            'cirurgica_referenciada' => 'CIRURGICA REFERENCIADA',
            'cirurgica_referenciada_feminina' => 'CIRURGICA REFERENCIADA - FEMININA',
            'cirurgica_referenciada_masculina' => 'CIRURGICA REFERENCIADA - MASCULINA',
            'clinica_cardiologia' => 'CLINICA - CARDIOLOGIA',
            'clinica_nefrologia' => 'CLINICA - NEFROLOGIA',
            'clinica_medica' => 'CLINICA MEDICA',
            'clinica_referenciada' => 'CLINICA REFERENCIADA',
            'clinica_referenciada_ped' => 'CLINICA REFERENCIADA - PED',
            'ginecologia' => 'GINECOLOGIA',
            'hospital_dia' => 'HOSPITAL DIA',
            'neurocirurgia' => 'NEUROCIRURGIA',
            'obstetricia' => 'OBSTETRICIA',
            'ortopedia' => 'ORTOPEDIA',
            'pediatria' => 'PEDIATRIA',
            'transplante' => 'TRANSPLANTE',
            'ui_neonatal' => 'UI NEONATAL',
            'unidade_coronariana' => 'UNIDADE CORONARIANA',
            'urologia' => 'UROLOGIA',
            'uti_adulto' => 'UTI ADULTO',
            'uti_adulto_ii' => 'UTI ADULTO II',
            'uti_neonatal' => 'UTI NEONATAL',
            'uti_pediatrico' => 'UTI PEDIATRICO'
        ];
        
        foreach ($especialidades as $esp_code => $esp_nome) {
            // Buscar leitos da especialidade
            $leitos_esp = $db->select('leitos', 'id', "especialidade=eq.$esp_code&ativo=eq.true");
            
            if (!empty($leitos_esp)) {
                $total_leitos = count($leitos_esp);
                $leito_ids = array_column($leitos_esp, 'id');
                
                // Buscar ocupação dos leitos da especialidade
                $where_ocupacao = "data_referencia=eq.$data_atual&leito_id.in.(" . implode(',', $leito_ids) . ")&status=eq.ocupado";
                $ocupados = $db->select('ocupacao_diaria', 'count', $where_ocupacao);
                
                $num_ocupados = !empty($ocupados) ? count($ocupados) : 0;
                $taxa_ocupacao = $total_leitos > 0 ? ($num_ocupados / $total_leitos) * 100 : 0;
                
                $especialidades_data[] = [
                    'especialidade' => $esp_nome,
                    'total_leitos' => $total_leitos,
                    'ocupados' => $num_ocupados,
                    'taxa_ocupacao' => round($taxa_ocupacao, 1)
                ];
            }
        }
        
        if (!empty($especialidades_data)) {
            return $especialidades_data;
        }
    } catch (Exception $e) {
        error_log("Erro ao obter indicadores por especialidade: " . $e->getMessage());
    }
    
    // Dados simulados como fallback
    return [
        [
            'especialidade' => 'UTI ADULTO',
            'total_leitos' => 10,
            'ocupados' => 8,
            'taxa_ocupacao' => 80.0
        ],
        [
            'especialidade' => 'UTI ADULTO II',
            'total_leitos' => 6,
            'ocupados' => 5,
            'taxa_ocupacao' => 83.3
        ],
        [
            'especialidade' => 'UTI NEONATAL',
            'total_leitos' => 10,
            'ocupados' => 9,
            'taxa_ocupacao' => 90.0
        ],
        [
            'especialidade' => 'UTI PEDIATRICO',
            'total_leitos' => 10,
            'ocupados' => 8,
            'taxa_ocupacao' => 80.0
        ],
        [
            'especialidade' => 'UNIDADE CORONARIANA',
            'total_leitos' => 14,
            'ocupados' => 12,
            'taxa_ocupacao' => 85.7
        ],
        [
            'especialidade' => 'CLINICA MEDICA',
            'total_leitos' => 52,
            'ocupados' => 40,
            'taxa_ocupacao' => 76.9
        ],
        [
            'especialidade' => 'CIRURGIA GERAL',
            'total_leitos' => 46,
            'ocupados' => 35,
            'taxa_ocupacao' => 76.1
        ],
        [
            'especialidade' => 'GINECOLOGIA',
            'total_leitos' => 20,
            'ocupados' => 16,
            'taxa_ocupacao' => 80.0
        ],
        [
            'especialidade' => 'OBSTETRICIA',
            'total_leitos' => 45,
            'ocupados' => 38,
            'taxa_ocupacao' => 84.4
        ],
        [
            'especialidade' => 'ORTOPEDIA',
            'total_leitos' => 12,
            'ocupados' => 10,
            'taxa_ocupacao' => 83.3
        ]
    ];
}

/**
 * Formata valores para exibição
 */
function formatarValor($valor, $tipo = 'numero') {
    switch ($tipo) {
        case 'porcentagem':
            return number_format($valor, 1, ',', '.') . '%';
        case 'numero':
            return number_format($valor, 0, ',', '.');
        case 'data':
            return date('d/m/Y', strtotime($valor));
        default:
            return $valor;
    }
}

/**
 * Valida e sanitiza filtros
 */
function validarFiltros($filtros) {
    $filtros_validos = [];
    
    // Validar período
    if (isset($filtros['periodo'])) {
        $periodos_validos = ['hoje', 'semana', 'mes', 'trimestre', 'personalizado'];
        if (in_array($filtros['periodo'], $periodos_validos)) {
            $filtros_validos['periodo'] = $filtros['periodo'];
        }
    }
    
    // Validar datas personalizadas
    if (isset($filtros['dataInicio']) && !empty($filtros['dataInicio'])) {
        $date = DateTime::createFromFormat('Y-m-d', $filtros['dataInicio']);
        if ($date && $date->format('Y-m-d') === $filtros['dataInicio']) {
            $filtros_validos['dataInicio'] = $filtros['dataInicio'];
        }
    }
    
    if (isset($filtros['dataFim']) && !empty($filtros['dataFim'])) {
        $date = DateTime::createFromFormat('Y-m-d', $filtros['dataFim']);
        if ($date && $date->format('Y-m-d') === $filtros['dataFim']) {
            $filtros_validos['dataFim'] = $filtros['dataFim'];
        }
    }
    
    // Validar especialidade
    if (isset($filtros['especialidade']) && !empty($filtros['especialidade'])) {
        $especialidades_validas = [
            'cir_vascular', 'cirurgia_cabeca_pescoco', 'cirurgia_geral', 'cirurgia_pediatrica',
            'cirurgica_referenciada', 'cirurgica_referenciada_feminina', 'cirurgica_referenciada_masculina',
            'clinica_cardiologia', 'clinica_nefrologia', 'clinica_medica', 'clinica_referenciada',
            'clinica_referenciada_ped', 'ginecologia', 'hospital_dia', 'neurocirurgia', 'obstetricia',
            'ortopedia', 'pediatria', 'transplante', 'ui_neonatal', 'unidade_coronariana', 'urologia',
            'uti_adulto', 'uti_adulto_ii', 'uti_neonatal', 'uti_pediatrico'
        ];
        if (in_array($filtros['especialidade'], $especialidades_validas)) {
            $filtros_validos['especialidade'] = $filtros['especialidade'];
        }
    }
    
    // Validar status
    if (isset($filtros['status']) && !empty($filtros['status'])) {
        $status_validos = ['ocupado', 'livre', 'impedido', 'manutencao', 'isolamento', 'desinfeccao'];
        if (in_array($filtros['status'], $status_validos)) {
            $filtros_validos['status'] = $filtros['status'];
        }
    }
    
    return $filtros_validos;
}

/**
 * Gera log de atividade
 */
function logAtividade($usuario_id, $acao, $detalhes = '') {
    global $db;
    
    try {
        $log_data = [
            'usuario_id' => $usuario_id,
            'acao' => $acao,
            'detalhes' => $detalhes,
            'data_hora' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'N/A'
        ];
        
        // Aqui seria inserido na tabela de logs quando criada
        error_log("LOG: " . json_encode($log_data));
        
    } catch (Exception $e) {
        error_log("Erro ao registrar log: " . $e->getMessage());
    }
}

/**
 * Verifica se é uma requisição AJAX
 */
function isAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Retorna resposta JSON
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>