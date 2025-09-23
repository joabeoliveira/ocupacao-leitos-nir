<?php
// Script para importar dados completos do arquivo XLS do SMSRio
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportarLeitosXLS {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function importarArquivo($caminhoArquivo) {
        $output = "📂 Importando dados completos do arquivo: $caminhoArquivo\n";
        
        try {
            // Verificar se arquivo existe
            if (!file_exists($caminhoArquivo)) {
                throw new Exception("Arquivo não encontrado: $caminhoArquivo");
            }
            
            // Carregar o arquivo XLS
            $spreadsheet = IOFactory::load($caminhoArquivo);
            $worksheet = $spreadsheet->getActiveSheet();
            
            // Obter todas as linhas
            $rows = $worksheet->toArray();
            
            $output .= "📊 Total de linhas encontradas: " . count($rows) . "\n";
            
            // Processar os dados completos
            $dados = $this->processarDadosCompletos($rows);
            $leitos = $dados['leitos'];
            $pacientes = $dados['pacientes'];
            $ocupacoes = $dados['ocupacoes'];
            $ocupacoesDetalhadas = $dados['ocupacoes_detalhadas'];
            
            // Limpar dados existentes
            $this->limparDados();
            
            // Inserir novos dados
            $this->inserirLeitos($leitos);
            $this->inserirPacientes($pacientes);
            $this->inserirOcupacoes($ocupacoes);
            $this->inserirOcupacoesDetalhadas($ocupacoesDetalhadas);
            
            $output .= "✅ Importação concluída com sucesso!\n";
            $output .= "🛏️ Total de leitos importados: " . count($leitos) . "\n";
            $output .= "👤 Total de pacientes importados: " . count($pacientes) . "\n";
            $output .= "📈 Total de registros de ocupação importados: " . count($ocupacoes) . "\n";
            $output .= "📋 Total de registros detalhados importados: " . count($ocupacoesDetalhadas) . "\n";
            
            return ['success' => true, 'message' => $output, 'count' => [
                'leitos' => count($leitos),
                'pacientes' => count($pacientes),
                'ocupacoes' => count($ocupacoes),
                'ocupacoes_detalhadas' => count($ocupacoesDetalhadas)
            ]];
            
        } catch (Exception $e) {
            $error_msg = "❌ Erro ao importar arquivo: " . $e->getMessage() . "\n";
            return ['success' => false, 'message' => $error_msg, 'error' => $e->getMessage()];
        }
    }
    
    private function processarDadosCompletos($rows) {
        $leitos = [];
        $pacientes = [];
        $ocupacoes = [];
        $ocupacoesDetalhadas = [];
        $pacientesUnicos = []; // Para evitar duplicatas
        
        // Identificar a linha de cabeçalhos (linha 3, índice 2)
        $headerRow = 2;
        
        // Processar cada linha de dados (a partir da linha 4, índice 3)
        $dataStartRow = $headerRow + 1;
        
        for ($i = $dataStartRow; $i < count($rows); $i++) {
            $row = $rows[$i];
            
            // Verificar se a linha tem dados suficientes
            if (count($row) >= 3 && !empty($row[0])) {
                $numEnf = trim($row[0]);
                
                // Pular linhas vazias ou cabeçalhos
                if (empty($numEnf) || $numEnf === 'NUM ENF') {
                    continue;
                }
                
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
                    'data_nasc' => isset($row[8]) ? $this->formatarData(trim($row[8])) : null,
                    'idade' => isset($row[9]) ? (int)trim($row[9]) : null,
                    'data_intern_leito' => isset($row[11]) ? $this->formatarDataHora(trim($row[11])) : null,
                    'prontuario' => isset($row[20]) ? trim($row[20]) : '',
                    'cid10' => isset($row[21]) ? trim($row[21]) : '',
                    'codigo_ser' => isset($row[22]) ? trim($row[22]) : '',
                    'perfil' => isset($row[23]) ? trim($row[23]) : '',
                    'bomba_infusora' => isset($row[24]) ? trim($row[24]) : '',
                    'suporte_cirurgico' => isset($row[25]) ? trim($row[25]) : '',
                    'suporte_alimentar' => isset($row[26]) ? trim($row[26]) : '',
                    'modo_ventilatorio' => isset($row[27]) ? trim($row[27]) : '',
                    'observacao' => isset($row[28]) ? trim($row[28]) : '',
                    'cronico' => isset($row[29]) ? $this->converterBooleano(trim($row[29])) : null,
                    'longa_permanencia' => isset($row[30]) ? $this->converterBooleano(trim($row[30])) : null,
                    'situacao_motivo_permanencia' => isset($row[31]) ? trim($row[31]) : '',
                    'gestante' => isset($row[32]) ? $this->converterBooleano(trim($row[32])) : null,
                    'inducao_ao_parto' => isset($row[33]) ? $this->converterBooleano(trim($row[33])) : null,
                    'arbovirose' => isset($row[34]) ? $this->converterBooleano(trim($row[34])) : null,
                    'viabilidade_dialise_peritoneal' => isset($row[35]) ? $this->converterBooleano(trim($row[35])) : null,
                    'infeccao_ativa_antibiotico' => isset($row[36]) ? $this->converterBooleano(trim($row[36])) : null,
                    'historico_cirurgias_intra_abdominais' => isset($row[37]) ? $this->converterBooleano(trim($row[37])) : null,
                    'doenca_neoplasica_avancada' => isset($row[38]) ? $this->converterBooleano(trim($row[38])) : null,
                    'hernia_inguinal_reparar' => isset($row[39]) ? $this->converterBooleano(trim($row[39])) : null,
                    'condicoes_alta_dialise' => isset($row[40]) ? $this->converterBooleano(trim($row[40])) : null,
                    'inserido_no_trs' => isset($row[41]) ? $this->converterBooleano(trim($row[41])) : null,
                    'suspeita_covid' => isset($row[12]) ? $this->converterBooleano(trim($row[12])) : null,
                    'pos_covid' => isset($row[13]) ? $this->converterBooleano(trim($row[13])) : null,
                    'motivo_impedimento' => isset($row[14]) ? trim($row[14]) : '',
                    'data_impedimento' => isset($row[15]) ? $this->formatarData(trim($row[15])) : null,
                    'data_sol_reserva' => isset($row[16]) ? $this->formatarData(trim($row[16])) : null,
                    'previsao_intern_reserva' => isset($row[17]) ? $this->formatarData(trim($row[17])) : null,
                    'acompanhamento_data_hora' => isset($row[18]) ? $this->formatarDataHora(trim($row[18])) : null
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
                            'data_nascimento' => $this->formatarData($dataNasc),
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
                        'data_entrada' => $this->formatarDataHora($dataInternacao),
                        'data_saida' => null
                    ];
                }
            }
        }
        
        return [
            'leitos' => $leitos,
            'pacientes' => $pacientes,
            'ocupacoes' => $ocupacoes,
            'ocupacoes_detalhadas' => $ocupacoesDetalhadas
        ];
    }
    
    private function formatarData($data) {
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
    
    private function formatarDataHora($dataHora) {
        // Formato da planilha: DD/MM/YYYY HH:MM:SS
        if (empty($dataHora)) return null;
        
        if (preg_match('/(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}:\d{2}:\d{2})/', $dataHora, $matches)) {
            return $matches[3] . '-' . $matches[2] . '-' . $matches[1] . ' ' . $matches[4];
        }
        return $dataHora;
    }
    
    private function converterBooleano($valor) {
        if (empty($valor)) return null;
        
        $valor = strtoupper(trim($valor));
        if ($valor === 'SIM' || $valor === 'S' || $valor === '1') {
            return true;
        } elseif ($valor === 'NÃO' || $valor === 'N' || $valor === '0') {
            return false;
        }
        return null;
    }
    
    private function limparDados() {
        try {
            // Deletar dados das tabelas em ordem correta
            $this->db->delete('ocupacao_detalhada', 'id=gt.0');
            $this->db->delete('ocupacao_diaria', 'id=gt.0');
            $this->db->delete('pacientes', 'id=gt.0');
            $this->db->delete('leitos', 'id=gt.0');
        } catch (Exception $e) {
            throw new Exception("Erro ao limpar dados: " . $e->getMessage());
        }
    }
    
    private function inserirLeitos($leitos) {
        try {
            if (!empty($leitos)) {
                $lotes = array_chunk($leitos, 50);
                foreach ($lotes as $lote) {
                    $this->db->insert('leitos', $lote);
                }
            }
        } catch (Exception $e) {
            throw new Exception("Erro ao inserir leitos: " . $e->getMessage());
        }
    }
    
    private function inserirPacientes($pacientes) {
        try {
            if (!empty($pacientes)) {
                $lotes = array_chunk($pacientes, 50);
                foreach ($lotes as $lote) {
                    $this->db->insert('pacientes', $lote);
                }
            }
        } catch (Exception $e) {
            throw new Exception("Erro ao inserir pacientes: " . $e->getMessage());
        }
    }
    
    private function inserirOcupacoes($ocupacoes) {
        try {
            if (!empty($ocupacoes)) {
                $lotes = array_chunk($ocupacoes, 50);
                foreach ($lotes as $lote) {
                    $this->db->insert('ocupacao_diaria', $lote);
                }
            }
        } catch (Exception $e) {
            throw new Exception("Erro ao inserir ocupações: " . $e->getMessage());
        }
    }
    
    private function inserirOcupacoesDetalhadas($ocupacoesDetalhadas) {
        try {
            if (!empty($ocupacoesDetalhadas)) {
                $lotes = array_chunk($ocupacoesDetalhadas, 50);
                foreach ($lotes as $lote) {
                    $this->db->insert('ocupacao_detalhada', $lote);
                }
            }
        } catch (Exception $e) {
            throw new Exception("Erro ao inserir ocupações detalhadas: " . $e->getMessage());
        }
    }
}

// Executar se chamado diretamente via CLI
if (php_sapi_name() === 'cli' || (isset($_SERVER['SCRIPT_NAME']) && basename($_SERVER['SCRIPT_NAME']) === basename(__FILE__))) {
    if ($argc < 2) {
        echo "Uso: php importar_leitos_xls.php <caminho_do_arquivo.xls>\n";
        exit(1);
    }
    
    $caminhoArquivo = $argv[1];
    
    if (!file_exists($caminhoArquivo)) {
        echo "❌ Arquivo não encontrado: $caminhoArquivo\n";
        exit(1);
    }
    
    $importador = new ImportarLeitosXLS();
    $resultado = $importador->importarArquivo($caminhoArquivo);
    
    echo $resultado['message'];
    
    if (!$resultado['success']) {
        exit(1);
    }
}
?>