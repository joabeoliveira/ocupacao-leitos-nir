<?php
// Script final para importar todos os dados do arquivo XLS do SMSRio
require_once 'vendor/autoload.php';
require_once 'config/database.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

echo "=== Importação Completa de Dados do SMSRio ===\n\n";

try {
    $db = new Database();
    
    // Carregar o arquivo XLS
    echo "📂 Carregando arquivo RelacaoLeitos.xls...\n";
    $spreadsheet = IOFactory::load('RelacaoLeitos.xls');
    $worksheet = $spreadsheet->getActiveSheet();
    
    // Obter todas as linhas
    $rows = $worksheet->toArray();
    echo "📊 Total de linhas encontradas: " . count($rows) . "\n";
    
    // Processar dados completos
    $leitos = [];
    $pacientes = [];
    $ocupacoes = [];
    $ocupacoesDetalhadas = [];
    $pacientesUnicos = []; // Para evitar duplicatas
    
    $headerRow = 2; // Linha 3 (índice 2)
    $dataStartRow = $headerRow + 1; // Linha 4 (índice 3)
    
    echo "🔄 Processando dados...\n";
    for ($i = $dataStartRow; $i < count($rows); $i++) {
        $row = $rows[$i];
        
        if (count($row) >= 3 && !empty($row[0])) {
            $numEnf = trim($row[0]);
            
            if (!empty($numEnf) && $numEnf !== 'NUM ENF') {
                // Dados do leito
                $leitoNumero = trim($row[1]);
                $nomeEnfermaria = trim($row[2]);
                $status = isset($row[3]) ? trim($row[3]) : '';
                
                $leitos[] = [
                    'num_enf' => $numEnf,
                    'leito' => $leitoNumero,
                    'nome_enfermaria' => $nomeEnfermaria
                ];
                
                // Dados detalhados da ocupação
                $ocupacaoDetalhada = [
                    'num_enf' => $numEnf,
                    'leito' => $leitoNumero,
                    'nome_enfermaria' => $nomeEnfermaria,
                    'status' => $status,
                    'nome_paciente' => isset($row[6]) ? trim($row[6]) : '',
                    'sexo' => isset($row[7]) ? trim($row[7]) : '',
                    'data_nasc' => isset($row[8]) ? formatarData(trim($row[8])) : null,
                    'idade' => isset($row[9]) ? (int)trim($row[9]) : null,
                    'data_intern_leito' => isset($row[11]) ? formatarDataHora(trim($row[11])) : null,
                    'prontuario' => isset($row[20]) ? trim($row[20]) : '',
                    'cid10' => isset($row[21]) ? trim($row[21]) : '',
                    'codigo_ser' => isset($row[22]) ? trim($row[22]) : '',
                    'perfil' => isset($row[23]) ? trim($row[23]) : '',
                    'bomba_infusora' => isset($row[24]) ? trim($row[24]) : '',
                    'suporte_cirurgico' => isset($row[25]) ? trim($row[25]) : '',
                    'suporte_alimentar' => isset($row[26]) ? trim($row[26]) : '',
                    'modo_ventilatorio' => isset($row[27]) ? trim($row[27]) : '',
                    'observacao' => isset($row[28]) ? trim($row[28]) : '',
                    'cronico' => isset($row[29]) ? converterBooleano(trim($row[29])) : null,
                    'longa_permanencia' => isset($row[30]) ? converterBooleano(trim($row[30])) : null,
                    'situacao_motivo_permanencia' => isset($row[31]) ? trim($row[31]) : '',
                    'gestante' => isset($row[32]) ? converterBooleano(trim($row[32])) : null,
                    'inducao_ao_parto' => isset($row[33]) ? converterBooleano(trim($row[33])) : null,
                    'arbovirose' => isset($row[34]) ? converterBooleano(trim($row[34])) : null,
                    'viabilidade_dialise_peritoneal' => isset($row[35]) ? converterBooleano(trim($row[35])) : null,
                    'infeccao_ativa_antibiotico' => isset($row[36]) ? converterBooleano(trim($row[36])) : null,
                    'historico_cirurgias_intra_abdominais' => isset($row[37]) ? converterBooleano(trim($row[37])) : null,
                    'doenca_neoplasica_avancada' => isset($row[38]) ? converterBooleano(trim($row[38])) : null,
                    'hernia_inguinal_reparar' => isset($row[39]) ? converterBooleano(trim($row[39])) : null,
                    'condicoes_alta_dialise' => isset($row[40]) ? converterBooleano(trim($row[40])) : null,
                    'inserido_no_trs' => isset($row[41]) ? converterBooleano(trim($row[41])) : null,
                    'suspeita_covid' => isset($row[12]) ? converterBooleano(trim($row[12])) : null,
                    'pos_covid' => isset($row[13]) ? converterBooleano(trim($row[13])) : null,
                    'motivo_impedimento' => isset($row[14]) ? trim($row[14]) : '',
                    'data_impedimento' => isset($row[15]) ? formatarData(trim($row[15])) : null,
                    'data_sol_reserva' => isset($row[16]) ? formatarData(trim($row[16])) : null,
                    'previsao_intern_reserva' => isset($row[17]) ? formatarData(trim($row[17])) : null,
                    'acompanhamento_data_hora' => isset($row[18]) ? formatarDataHora(trim($row[18])) : null
                ];
                
                $ocupacoesDetalhadas[] = $ocupacaoDetalhada;
                
                // Processar dados do paciente se o leito estiver ocupado
                if ($status === 'OCUPADO' && isset($row[6])) {
                    $nomePaciente = isset($row[6]) ? trim($row[6]) : '';
                    $sexo = isset($row[7]) ? trim($row[7]) : '';
                    $dataNasc = isset($row[8]) ? trim($row[8]) : '';
                    $idade = isset($row[9]) ? trim($row[9]) : '';
                    $dataInternacao = isset($row[11]) ? trim($row[11]) : '';
                    $prontuario = isset($row[20]) ? trim($row[20]) : '';
                    $cid10 = isset($row[21]) ? trim($row[21]) : '';
                    
                    // Criar identificador único para o paciente
                    $pacienteKey = md5($nomePaciente . $dataNasc . $prontuario);
                    
                    // Adicionar paciente se não existir ainda
                    if (!isset($pacientesUnicos[$pacienteKey])) {
                        $pacientesUnicos[$pacienteKey] = true;
                        $pacientes[] = [
                            'nome' => $nomePaciente,
                            'sexo' => $sexo,
                            'data_nascimento' => formatarData($dataNasc),
                            'idade' => (int)$idade,
                            'prontuario' => $prontuario,
                            'cid10' => $cid10
                        ];
                    }
                    
                    // Adicionar registro de ocupação
                    $ocupacoes[] = [
                        'data_referencia' => date('Y-m-d'),
                        'leito_id' => null, // Será atualizado após inserção
                        'paciente_id' => null, // Será atualizado após inserção
                        'status' => $status,
                        'data_entrada' => formatarDataHora($dataInternacao),
                        'data_saida' => null
                    ];
                }
            }
        }
    }
    
    echo "✅ Processamento concluído!\n";
    echo "   🛏️  Leitos: " . count($leitos) . "\n";
    echo "   👤 Pacientes: " . count($pacientes) . "\n";
    echo "   📈 Ocupações: " . count($ocupacoes) . "\n";
    echo "   📋 Detalhadas: " . count($ocupacoesDetalhadas) . "\n\n";
    
    // Limpar dados existentes
    echo "🗑️  Limpando dados existentes...\n";
    $db->delete('ocupacao_detalhada', 'id=gt.0');
    $db->delete('ocupacao_diaria', 'id=gt.0');
    $db->delete('pacientes', 'id=gt.0');
    $db->delete('leitos', 'id=gt.0');
    
    // Inserir novos dados
    echo "📥 Inserindo novos dados...\n";
    
    // Inserir leitos
    if (!empty($leitos)) {
        $lotes = array_chunk($leitos, 50);
        foreach ($lotes as $lote) {
            $db->insert('leitos', $lote);
        }
        echo "   ✅ Leitos inseridos\n";
    }
    
    // Inserir pacientes
    if (!empty($pacientes)) {
        $lotes = array_chunk($pacientes, 50);
        foreach ($lotes as $lote) {
            $db->insert('pacientes', $lote);
        }
        echo "   ✅ Pacientes inseridos\n";
    }
    
    // Inserir ocupações diárias
    if (!empty($ocupacoes)) {
        $lotes = array_chunk($ocupacoes, 50);
        foreach ($lotes as $lote) {
            $db->insert('ocupacao_diaria', $lote);
        }
        echo "   ✅ Ocupações diárias inseridas\n";
    }
    
    // Inserir ocupações detalhadas
    if (!empty($ocupacoesDetalhadas)) {
        $lotes = array_chunk($ocupacoesDetalhadas, 50);
        foreach ($lotes as $lote) {
            $db->insert('ocupacao_detalhada', $lote);
        }
        echo "   ✅ Ocupações detalhadas inseridas\n";
    }
    
    echo "\n🎉 Importação concluída com sucesso!\n";
    echo "📊 Resumo:\n";
    echo "   🛏️  Leitos: " . count($leitos) . "\n";
    echo "   👤 Pacientes: " . count($pacientes) . "\n";
    echo "   📈 Ocupações: " . count($ocupacoes) . "\n";
    echo "   📋 Detalhadas: " . count($ocupacoesDetalhadas) . "\n";
    
} catch (Exception $e) {
    echo "❌ Erro na importação: " . $e->getMessage() . "\n";
    exit(1);
}

// Funções auxiliares
function formatarData($data) {
    // Formato da planilha: YYYY-MM-DD ou DD/MM/YYYY
    if (empty($data)) return null;
    
    if (strpos($data, '-') !== false) {
        return $data; // Já está no formato correto
    } elseif (strpos($data, '/') !== false) {
        $partes = explode('/', $data);
        if (count($partes) == 3) {
            return $partes[2] . '-' . $partes[1] . '-' . $partes[0];
        }
    }
    return $data;
}

function formatarDataHora($dataHora) {
    // Formato da planilha: DD/MM/YYYY HH:MM:SS
    if (empty($dataHora)) return null;
    
    if (preg_match('/(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}:\d{2}:\d{2})/', $dataHora, $matches)) {
        return $matches[3] . '-' . $matches[2] . '-' . $matches[1] . ' ' . $matches[4];
    }
    return $dataHora;
}

function converterBooleano($valor) {
    if (empty($valor)) return null;
    
    $valor = strtoupper(trim($valor));
    if ($valor === 'SIM' || $valor === 'S' || $valor === '1') {
        return true;
    } elseif ($valor === 'NÃO' || $valor === 'N' || $valor === '0') {
        return false;
    }
    return null;
}
?>