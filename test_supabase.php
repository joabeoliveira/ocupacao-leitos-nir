<?php
require_once 'config/database.php';

echo "Testando conexão com Supabase...\n";

try {
    $db = new Database();
    
    // Testar leitos
    $leitos = $db->select('leitos', '*', '', '', '1');
    echo "Leitos encontrados: " . count($leitos) . "\n";
    
    if (!empty($leitos)) {
        // Contar total de leitos
        $totalLeitos = $db->select('leitos', 'id', '');
        echo "Total de leitos no banco: " . count($totalLeitos) . "\n";
        
        // Mostrar estrutura de leitos
        echo "Estrutura da tabela leitos:\n";
        foreach ($leitos[0] as $coluna => $valor) {
            echo "  - $coluna\n";
        }
        
        // Mostrar alguns leitos como exemplo
        $leitosExemplo = $db->select('leitos', '*', '', 'id', '5');
        echo "\nExemplo de leitos importados:\n";
        foreach ($leitosExemplo as $leito) {
            echo "  - Enfermaria: " . $leito['num_enf'] . ", Leito: " . $leito['leito'] . ", Nome: " . $leito['nome_enfermaria'] . "\n";
        }
    }
    
    // Testar ocupacao_diaria
    try {
        $ocupacoes = $db->select('ocupacao_diaria', '*', '', '', '1');
        echo "\nRegistros de ocupação encontrados: " . count($ocupacoes) . "\n";
        
        if (!empty($ocupacoes)) {
            echo "Estrutura da tabela ocupacao_diaria:\n";
            foreach ($ocupacoes[0] as $coluna => $valor) {
                echo "  - $coluna\n";
            }
        }
    } catch (Exception $e) {
        echo "\nTabela ocupacao_diaria não encontrada ou erro ao acessar: " . $e->getMessage() . "\n";
    }
    
    // Testar pacientes
    try {
        $pacientes = $db->select('pacientes', '*', '', '', '1');
        echo "\nPacientes encontrados: " . count($pacientes) . "\n";
        
        if (!empty($pacientes)) {
            echo "Estrutura da tabela pacientes:\n";
            foreach ($pacientes[0] as $coluna => $valor) {
                echo "  - $coluna\n";
            }
        }
    } catch (Exception $e) {
        echo "\nTabela pacientes não encontrada ou erro ao acessar: " . $e->getMessage() . "\n";
    }
    
    echo "\nConexão com Supabase está funcionando corretamente!\n";
} catch (Exception $e) {
    echo "Erro ao conectar com Supabase: " . $e->getMessage() . "\n";
}
?>