<?php
require_once 'config/database.php';

$db = new Database();

echo "Verificando tabelas no Supabase...\n\n";

// Função para verificar estrutura de tabela
function verificarEstruturaTabela($db, $nomeTabela) {
    try {
        echo "Tentando determinar estrutura da tabela '$nomeTabela'...\n";
        
        // Tentar selecionar registros para entender a estrutura
        try {
            $result = $db->select($nomeTabela, '*', '', '', '1');
            if (!empty($result)) {
                echo "   ✅ Estrutura encontrada:\n";
                foreach ($result[0] as $coluna => $valor) {
                    echo "      - $coluna\n";
                }
            } else {
                echo "   ⚠️  Tabela vazia ou não encontrada\n";
            }
        } catch (Exception $e) {
            echo "   ❌ Erro ao acessar tabela: " . $e->getMessage() . "\n";
        }
        
    } catch (Exception $e) {
        echo "Erro ao verificar estrutura: " . $e->getMessage() . "\n";
    }
}

$tabelas = ['leitos', 'pacientes', 'ocupacao_diaria', 'ocupacao_detalhada'];

foreach ($tabelas as $tabela) {
    echo "\n" . str_repeat("-", 50) . "\n";
    echo "Tabela: $tabela\n";
    echo str_repeat("-", 50) . "\n";
    verificarEstruturaTabela($db, $tabela);
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "INSTRUÇÕES PARA ATUALIZAR AS TABELAS:\n";
echo str_repeat("=", 50) . "\n";
echo "1. Acesse o painel do Supabase\n";
echo "2. Vá para o SQL Editor\n";
echo "3. Execute o script em sql/atualizar_tabelas_corrigido.sql\n";
echo "4. Após a execução, execute REFRESH SCHEMA\n";
echo "5. Execute este script novamente para verificar\n";
?>