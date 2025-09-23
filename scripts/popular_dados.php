<?php
// Script para popular o Supabase com dados hospitalares
require_once __DIR__ . '/../config/database.php';

class PopularDados {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function verificarEPopular() {
        echo "🏥 Verificando dados no Supabase...\n";
        
        // Verificar se já existem dados
        if ($this->verificarSeTemDados()) {
            echo "✅ Dados já existem no Supabase.\n";
            // Perguntar se deseja recriar os dados
            echo "Deseja recriar os dados? (s/n): ";
            $handle = fopen("php://stdin", "r");
            $line = fgets($handle);
            fclose($handle);
            
            if (trim($line) !== 's') {
                return true;
            }
            
            // Limpar dados existentes
            $this->limparDados();
        }
        
        echo "📊 Populando Supabase com dados hospitalares...\n";
        
        try {
            $this->criarLeitos();
            $this->criarPacientes(); 
            $this->criarOcupacaoDiaria();
            $this->criarUsuarios();
            
            echo "✅ Dados populados com sucesso!\n";
            return true;
            
        } catch (Exception $e) {
            echo "❌ Erro ao popular dados: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    private function verificarSeTemDados() {
        try {
            $leitos = $this->db->select('leitos', 'count', '', '', '1');
            return !empty($leitos) && count($leitos) > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function criarLeitos() {
        echo "bett️ Criando leitos...\n";
        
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
        
        $status_opcoes = ['livre', 'ocupado', 'impedido', 'manutencao', 'isolamento'];
        $leitos = [];
        
        // Distribuição exata baseada nos dados reais da SMSRio (423 leitos no total)
        $distribuicao_leitos = [
            'uti_adulto' => 10,
            'uti_adulto_ii' => 6,
            'uti_neonatal' => 10,
            'uti_pediatrico' => 10,
            'ui_neonatal' => 20,
            'unidade_coronariana' => 14,
            'clinica_medica' => 52,
            'clinica_cardiologia' => 18,
            'clinica_nefrologia' => 16,
            'clinica_referenciada' => 4,
            'clinica_referenciada_ped' => 18,
            'cirurgia_geral' => 46,
            'cir_vascular' => 6,
            'cirurgia_cabeca_pescoco' => 8,
            'cirurgia_pediatrica' => 6,
            'neurocirurgia' => 16,
            'cirurgica_referenciada' => 10,
            'cirurgica_referenciada_feminina' => 9,
            'cirurgica_referenciada_masculina' => 9,
            'ginecologia' => 20,
            'obstetricia' => 45,
            'ortopedia' => 12,
            'pediatria' => 15,
            'urologia' => 15,
            'transplante' => 13,
            'hospital_dia' => 15
        ];
        
        $andar = 1;
        
        foreach ($distribuicao_leitos as $esp_code => $quantidade) {
            // Definir tipo de leito baseado na especialidade
            $tipo_leito = 'Enfermaria';
            if (strpos($esp_code, 'uti_') === 0 || strpos($esp_code, 'ui_') === 0 || $esp_code === 'unidade_coronariana') {
                $tipo_leito = 'UTI';
            } elseif (strpos($esp_code, 'cirurg') !== false) {
                $tipo_leito = 'Cirurgia';
            } elseif ($esp_code === 'hospital_dia') {
                $tipo_leito = 'Hospital Dia';
            }
            
            // Gerar código da ala baseado na especialidade
            $codigo_ala = strtoupper(substr($esp_code, 0, 4));
            if ($esp_code === 'cirurgia_cabeca_pescoco') $codigo_ala = 'CCP';
            if ($esp_code === 'cirurgica_referenciada_feminina') $codigo_ala = 'CRF';
            if ($esp_code === 'cirurgica_referenciada_masculina') $codigo_ala = 'CRM';
            if ($esp_code === 'clinica_referenciada_ped') $codigo_ala = 'CRP';
            if ($esp_code === 'unidade_coronariana') $codigo_ala = 'UCO';
            
            for ($i = 1; $i <= $quantidade; $i++) {
                $leitos[] = [
                    'numero' => $codigo_ala . '-' . $andar . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'ala' => $especialidades[$esp_code],
                    'andar' => $andar,
                    'especialidade' => $esp_code,
                    'tipo' => $tipo_leito,
                    'status' => $status_opcoes[array_rand($status_opcoes)],
                    'observacoes' => $especialidades[$esp_code],
                    'ativo' => true
                ];
            }
            
            // Avançar andar a cada 2-3 especialidades
            if (rand(0, 1)) $andar++;
        }
        
        // Inserir leitos em lotes
        $this->inserirEmLotes('leitos', $leitos);
        echo "✅ " . count($leitos) . " leitos criados.\n";
    }
    
    private function criarPacientes() {
        echo "👥 Criando pacientes...\n";
        
        $nomes = [
            'Ana Silva Santos', 'João Pedro Oliveira', 'Maria José Costa', 'Carlos Eduardo Lima',
            'Fernanda Alves Souza', 'Ricardo Santos Ferreira', 'Juliana Pereira Rocha', 'Bruno Henrique Castro',
            'Patrícia Rodrigues Dias', 'Marcos Antônio Ribeiro', 'Luciana Fernandes Almeida', 'André Luiz Barbosa',
            'Camila Vitória Nascimento', 'Rafael Augusto Cardoso', 'Gabriela Cristina Martins', 'Diego Henrique Gomes',
            'Aline Beatriz Monteiro', 'Thiago Alexandre Cunha', 'Vanessa Caroline Moreira', 'Leonardo Fábio Araújo'
        ];
        
        $convenios = ['SUS', 'Amil', 'Bradesco Saúde', 'Unimed', 'São Bernardo', 'Particular'];
        $pacientes = [];
        
        for ($i = 0; $i < 150; $i++) {
            $nome = $nomes[array_rand($nomes)];
            $cpf = $this->gerarCpf();
            $dataNasc = date('Y-m-d', strtotime('-' . rand(1, 80) . ' years -' . rand(1, 365) . ' days'));
            
            $pacientes[] = [
                'nome' => $nome . ' ' . $i,
                'cpf' => $cpf,
                'data_nascimento' => $dataNasc,
                'sexo' => rand(0, 1) ? 'M' : 'F',
                'telefone' => '(21) 9' . rand(1000, 9999) . '-' . rand(1000, 9999),
                'endereco' => 'Rua ' . chr(rand(65, 90)) . ', ' . rand(1, 999) . ' - Rio de Janeiro, RJ',
                'convenio' => $convenios[array_rand($convenios)],
                'numero_convenio' => rand(100000, 999999),
                'contato_emergencia' => 'Contato ' . rand(1, 999) . ' - (21) 9' . rand(1000, 9999) . '-' . rand(1000, 9999),
                'observacoes_medicas' => 'Observações médicas do paciente',
                'ativo' => true
            ];
        }
        
        $this->inserirEmLotes('pacientes', $pacientes);
        echo "✅ " . count($pacientes) . " pacientes criados.\n";
    }
    
    private function criarOcupacaoDiaria() {
        echo "📅 Criando ocupação diária...\n";
        
        // Obter todos os leitos criados
        $leitos = $this->db->select('leitos', 'id', '', '', '');
        $leito_ids = array_column($leitos, 'id');
        $total_leitos = count($leito_ids);
        
        if ($total_leitos == 0) {
            echo "⚠️ Nenhum leito encontrado para criar ocupação.\n";
            return;
        }
        
        $ocupacoes = [];
        
        for ($dia = 29; $dia >= 0; $dia--) {
            $data = date('Y-m-d', strtotime('-' . $dia . ' days'));
            
            // Simular ocupação de leitos (70-90% ocupação)
            $ocupacao_percent = rand(70, 90);
            $leitos_ocupados = round($total_leitos * ($ocupacao_percent / 100));
            
            // Selecionar leitos ocupados aleatoriamente
            $leitos_selecionados = array_rand($leito_ids, min($leitos_ocupados, $total_leitos));
            if (!is_array($leitos_selecionados)) {
                $leitos_selecionados = [$leitos_selecionados];
            }
            
            foreach ($leitos_selecionados as $index) {
                $leito_id = $leito_ids[$index];
                $paciente_id = rand(1, 150);
                
                $ocupacoes[] = [
                    'data_referencia' => $data,
                    'leito_id' => $leito_id,
                    'paciente_id' => $paciente_id,
                    'data_entrada' => $data . ' ' . rand(6, 23) . ':' . rand(10, 59) . ':00',
                    'status' => 'ocupado',
                    'observacoes' => 'Paciente internado',
                    'usuario_registro' => 'sistema'
                ];
            }
            
            // Adicionar alguns leitos impedidos/manutenção
            $impedidos = rand(5, min(15, $total_leitos - $leitos_ocupados));
            if ($impedidos > 0) {
                $leitos_disponiveis = array_diff($leito_ids, array_map(function($item) use ($leitos_selecionados, $leito_ids) {
                    return $leito_ids[$item];
                }, $leitos_selecionados));
                
                if (count($leitos_disponiveis) > 0) {
                    $leitos_impedidos = array_rand($leitos_disponiveis, min($impedidos, count($leitos_disponiveis)));
                    if (!is_array($leitos_impedidos)) {
                        $leitos_impedidos = [$leitos_impedidos];
                    }
                    
                    foreach ($leitos_impedidos as $index) {
                        $leito_id = $leito_ids[$index];
                        $status = ['impedido', 'manutencao', 'isolamento'][array_rand(['impedido', 'manutencao', 'isolamento'])];
                        
                        $ocupacoes[] = [
                            'data_referencia' => $data,
                            'leito_id' => $leito_id,
                            'paciente_id' => null,
                            'status' => $status,
                            'motivo_impedimento' => 'Motivo: ' . $status,
                            'observacoes' => 'Leito em ' . $status,
                            'usuario_registro' => 'sistema'
                        ];
                    }
                }
            }
        }
        
        $this->inserirEmLotes('ocupacao_diaria', $ocupacoes);
        echo "✅ " . count($ocupacoes) . " registros de ocupação criados.\n";
    }
    
    private function criarUsuarios() {
        echo "👤 Criando usuários...\n";
        
        $usuarios = [
            [
                'nome' => 'Administrador do Sistema',
                'email' => 'admin@smsrio.rj.gov.br',
                'senha_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'papel' => 'admin',
                'ativo' => true
            ],
            [
                'nome' => 'Gestor NIR',
                'email' => 'gestor@smsrio.rj.gov.br',
                'senha_hash' => password_hash('gestor123', PASSWORD_DEFAULT),
                'papel' => 'gestor',
                'ativo' => true
            ],
            [
                'nome' => 'Usuário 1',
                'email' => 'usuario1@smsrio.rj.gov.br',
                'senha_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'papel' => 'usuario',
                'ativo' => true
            ],
            [
                'nome' => 'Usuário 2',
                'email' => 'usuario2@smsrio.rj.gov.br',
                'senha_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'papel' => 'usuario',
                'ativo' => true
            ],
            [
                'nome' => 'Usuário 3',
                'email' => 'usuario3@smsrio.rj.gov.br',
                'senha_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'papel' => 'usuario',
                'ativo' => true
            ]
        ];
        
        foreach ($usuarios as $usuario) {
            try {
                $this->db->insert('usuarios', $usuario);
            } catch (Exception $e) {
                // Usuário já existe, continuar
            }
        }
        
        echo "✅ " . count($usuarios) . " usuários criados.\n";
    }
    
    private function inserirEmLotes($tabela, $dados, $lote_size = 50) {
        $lotes = array_chunk($dados, $lote_size);
        
        foreach ($lotes as $lote) {
            try {
                $this->db->insert($tabela, $lote);
            } catch (Exception $e) {
                echo "⚠️ Erro ao inserir lote na tabela $tabela: " . $e->getMessage() . "\n";
            }
        }
    }
    
    private function limparDados() {
        try {
            echo "🗑️ Limpando dados existentes...\n";
            // Deletar dados em ordem reversa para evitar problemas de FK
            $this->db->delete('ocupacao_diaria', '');
            $this->db->delete('pacientes', '');
            $this->db->delete('leitos', '');
            echo "✅ Dados limpos com sucesso.\n";
        } catch (Exception $e) {
            echo "⚠️ Erro ao limpar dados: " . $e->getMessage() . "\n";
        }
    }
    
    private function gerarCpf() {
        $cpf = '';
        for ($i = 0; $i < 11; $i++) {
            $cpf .= rand(0, 9);
        }
        return $cpf;
    }
}

// Executar se chamado diretamente
if (php_sapi_name() === 'cli' || basename(__FILE__) === basename($_SERVER['SCRIPT_NAME'])) {
    $populator = new PopularDados();
    $populator->verificarEPopular();
}
?>