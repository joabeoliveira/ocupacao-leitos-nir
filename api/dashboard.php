<?php
// API endpoint para dados do dashboard
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Verificar se é uma requisição AJAX ou local
$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Permitir acesso local também
$is_local = isset($_SERVER['HTTP_HOST']) && 
            (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
             strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);

if (!$is_ajax && !$is_local) {
    http_response_code(403);
    echo json_encode(['error' => 'Acesso negado']);
    exit;
}

try {
    // Obter filtros da requisição
    $input = json_decode(file_get_contents('php://input'), true);
    $filtros = validarFiltros($input ?: []);
    
    // Obter dados do dashboard
    $data = getDashboardData($filtros);
    
    if (empty($data)) {
        throw new Exception('Nenhum dado encontrado');
    }
    
    // Retornar dados em JSON
    jsonResponse([
        'success' => true,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s'),
        'filtros_aplicados' => $filtros
    ]);
    
} catch (Exception $e) {
    error_log("Erro na API dashboard: " . $e->getMessage());
    
    jsonResponse([
        'success' => false,
        'error' => 'Erro interno do servidor',
        'message' => $e->getMessage()
    ], 500);
}
?>