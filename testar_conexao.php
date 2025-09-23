<?php
require_once 'config/database.php';

echo "Testando conexão com o Supabase e estrutura das tabelas...\n\n";

$db = new Database();

// Testar conexão
try {
    // Testar consulta simples
    $result = $db->select('leitos', 'count', '', '', '1');
    echo "✅ Conexão com Supabase estabelecida com sucesso!\n\n";
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage() . "\n";
    exit(1);
}

// Testar estrutura das tabelas
$tabelas = ['leitos', 'pacientes', 'ocupacao_diaria', 'ocupacao_detalhada'];

foreach ($tabelas as $tabela) {
    echo "Testando tabela: $tabela\n";
    try {
        // Tentar selecionar registros
        $result = $db->select($tabela, '*', '', '', '1');
        echo "   ✅ Tabela acessível\n";
        
        if (!empty($result)) {
            echo "   📊 Estrutura da tabela:\n";
            foreach ($result[0] as $coluna => $valor) {
                echo "      - $coluna: " . (is_null($valor) ? 'NULL' : gettype($valor)) . "\n";
            }
        } else {
            echo "   ⚠️  Tabela vazia\n";
        }
    } catch (Exception $e) {
        echo "   ❌ Erro ao acessar tabela: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "Teste concluído!\n";
?>