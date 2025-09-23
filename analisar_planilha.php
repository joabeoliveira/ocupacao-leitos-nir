<?php
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

echo "Analisando estrutura completa da planilha RelacaoLeitos.xls...\n\n";

try {
    // Carregar o arquivo XLS
    $spreadsheet = IOFactory::load('RelacaoLeitos.xls');
    $worksheet = $spreadsheet->getActiveSheet();
    
    // Obter todas as linhas
    $rows = $worksheet->toArray();
    
    echo "Total de linhas: " . count($rows) . "\n\n";
    
    // Identificar a linha de cabeçalhos (linha 3)
    $headerRow = 2; // Índice 2 (terceira linha)
    $headers = $rows[$headerRow];
    
    echo "Cabeçalhos das colunas (linha " . ($headerRow + 1) . "):\n";
    foreach ($headers as $colIndex => $header) {
        $headerName = trim($header);
        if (!empty($headerName)) {
            echo "Coluna " . ($colIndex + 1) . ": '$headerName'\n";
        }
    }
    
    echo "\nAnálise das primeiras linhas de dados:\n";
    echo str_repeat("-", 80) . "\n";
    
    // Analisar algumas linhas de dados
    $dataStartRow = $headerRow + 1;
    $sampleRows = min(10, count($rows) - $dataStartRow);
    
    for ($i = 0; $i < $sampleRows; $i++) {
        $rowIndex = $dataStartRow + $i;
        if (!isset($rows[$rowIndex])) continue;
        
        $dataRow = $rows[$rowIndex];
        $numEnf = isset($dataRow[0]) ? trim($dataRow[0]) : '';
        
        // Pular linhas vazias
        if (empty($numEnf)) continue;
        
        echo "Linha " . ($rowIndex + 1) . " - Leito: $numEnf\n";
        
        // Mostrar dados relevantes
        $relevantColumns = [
            0 => 'NUM ENF',
            1 => 'LEITO',
            2 => 'NOME ENFERMARIA',
            3 => 'STATUS',
            6 => 'NOME PACIENTE',
            7 => 'SEXO',
            8 => 'DATA NASC',
            9 => 'IDADE',
            11 => 'DATA INTERN LEITO',
            19 => 'PRONTUÁRIO',
            20 => 'CID 10'
        ];
        
        foreach ($relevantColumns as $colIndex => $colName) {
            if (isset($dataRow[$colIndex])) {
                $value = trim($dataRow[$colIndex]);
                if (!empty($value)) {
                    echo "  $colName: $value\n";
                }
            }
        }
        echo "\n";
    }
    
    // Contar leitos por status
    echo "Resumo por status:\n";
    $statusCount = [];
    for ($i = $dataStartRow; $i < count($rows); $i++) {
        if (!isset($rows[$i][0]) || empty(trim($rows[$i][0]))) continue;
        
        $status = isset($rows[$i][3]) ? trim($rows[$i][3]) : 'N/A';
        if (!isset($statusCount[$status])) {
            $statusCount[$status] = 0;
        }
        $statusCount[$status]++;
    }
    
    foreach ($statusCount as $status => $count) {
        echo "  $status: $count leitos\n";
    }
    
} catch (Exception $e) {
    echo "Erro ao analisar planilha: " . $e->getMessage() . "\n";
}
?>