<?php
require_once 'scripts/popular_dados.php';

echo "Forçando repopulação dos dados...\n";

$populator = new PopularDados();
$populator->verificarEPopular();

echo "✅ Processo de repopulação concluído!\n";
?>