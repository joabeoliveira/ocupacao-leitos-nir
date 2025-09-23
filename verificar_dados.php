<?php
require_once 'config/database.php';

echo "Verificando dados inseridos no Supabase...\n\n";

$db = new Database();

try {
    // Verificar leitos
    echo "Verificando leitos...\n";
    $leitos = $db->select('leitos', '*', '', 'id.asc', '10');
    
    if (!empty($leitos)) {
        echo "✅ " . count($leitos) . " leitos encontrados:\n";
        foreach ($leitos as $leito) {
            echo "   - ID: {$leito['id']}, Enf: {$leito['num_enf']}, Leito: {$leito['leito']}, Enfermaria: {$leito['nome_enfermaria']}\n";
        }
    } else {
        echo "⚠️  Nenhum leito encontrado\n";
    }
    
    // Verificar total de leitos
    $totalLeitos = $db->select('leitos', 'count', '');
    echo "\nTotal de leitos na base: " . (isset($totalLeitos[0]['count']) ? $totalLeitos[0]['count'] : count($totalLeitos)) . "\n";
    
} catch (Exception $e) {
    echo "❌ Erro ao verificar dados: " . $e->getMessage() . "\n";
}
?>