<?php
// Script simplificado para testar importação de leitos
require_once 'vendor/autoload.php';
require_once 'config/database.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

echo "Testando importação simplificada de leitos...\n";

try {
    $db = new Database();
    
    // Carregar o arquivo XLS
    echo "Carregando arquivo RelacaoLeitos.xls...\n";
    $spreadsheet = IOFactory::load('RelacaoLeitos.xls');
    $worksheet = $spreadsheet->getActiveSheet();
    
    // Obter todas as linhas
    $rows = $worksheet->toArray();
    echo "Total de linhas: " . count($rows) . "\n";
    
    // Processar dados de leitos
    $leitos = [];
    $headerRow = 2; // Linha 3 (índice 2)
    $dataStartRow = $headerRow + 1; // Linha 4 (índice 3)
    
    echo "Processando dados de leitos...\n";
    for ($i = $dataStartRow; $i < min(10, count($rows)); $i++) {
        $row = $rows[$i];
        
        if (count($row) >= 3 && !empty($row[0])) {
            $numEnf = trim($row[0]);
            
            if (!empty($numEnf) && $numEnf !== 'NUM ENF') {
                $leitoNumero = trim($row[1]);
                $nomeEnfermaria = trim($row[2]);
                
                $leitos[] = [
                    'num_enf' => $numEnf,
                    'leito' => $leitoNumero,
                    'nome_enfermaria' => $nomeEnfermaria
                ];
                
                echo "Leito: $numEnf - $leitoNumero - $nomeEnfermaria\n";
            }
        }
    }
    
    echo "\nInserindo " . count($leitos) . " leitos no banco...\n";
    
    // Limpar dados existentes
    echo "Limpando dados existentes...\n";
    $db->delete('leitos', 'id=gt.0');
    
    // Inserir novos dados
    if (!empty($leitos)) {
        $lotes = array_chunk($leitos, 50);
        foreach ($lotes as $lote) {
            $db->insert('leitos', $lote);
        }
    }
    
    echo "✅ Importação de teste concluída com sucesso!\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?>