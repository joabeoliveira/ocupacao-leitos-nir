<?php
// Script para contar leitos nos arquivos CSV

function contarLeitosCSV($arquivo) {
    $handle = fopen($arquivo, "r");
    if (!$handle) {
        return 0;
    }
    
    $count = 0;
    $linha = 0;
    
    while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
        $linha++;
        
        // Pular as primeiras linhas de cabeçalho
        if ($linha <= 3) {
            continue;
        }
        
        // Verificar se é uma linha de leito (começa com número)
        if (isset($data[0]) && is_numeric($data[0])) {
            $count++;
        }
    }
    
    fclose($handle);
    return $count;
}

function contarLeitosPorEspecialidadeCSV($arquivo) {
    $handle = fopen($arquivo, "r");
    if (!$handle) {
        return [];
    }
    
    $especialidades = [];
    $linha = 0;
    
    while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
        $linha++;
        
        // Pular as primeiras linhas de cabeçalho
        if ($linha <= 3) {
            continue;
        }
        
        // Verificar se é uma linha de leito (começa com número)
        if (isset($data[0]) && is_numeric($data[0]) && isset($data[2])) {
            $especialidade = trim($data[2]);
            if (!isset($especialidades[$especialidade])) {
                $especialidades[$especialidade] = 0;
            }
            $especialidades[$especialidade]++;
        }
    }
    
    fclose($handle);
    return $especialidades;
}

// Contar leitos no primeiro arquivo
$arquivo1 = 'relacao-leitos-hfb - Página1.csv';
$total1 = contarLeitosCSV($arquivo1);
$especialidades1 = contarLeitosPorEspecialidadeCSV($arquivo1);

echo "=== Arquivo: $arquivo1 ===\n";
echo "Total de leitos: $total1\n\n";
echo "Leitos por especialidade:\n";
foreach ($especialidades1 as $esp => $count) {
    echo "$esp: $count\n";
}

echo "\n" . str_repeat("=", 50) . "\n\n";

// Contar leitos no segundo arquivo
$arquivo2 = 'dados-diario-SMSRio - Página1.csv';
$total2 = contarLeitosCSV($arquivo2);
$especialidades2 = contarLeitosPorEspecialidadeCSV($arquivo2);

echo "=== Arquivo: $arquivo2 ===\n";
echo "Total de leitos: $total2\n\n";
echo "Leitos por especialidade:\n";
foreach ($especialidades2 as $esp => $count) {
    echo "$esp: $count\n";
}

?>