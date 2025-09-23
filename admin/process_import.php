<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

// Verificar se é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

// Incluir a classe de importação
require_once '../scripts/importar_leitos_xls.php';

// Verificar se o arquivo foi enviado
if (!isset($_FILES['arquivo']) || $_FILES['arquivo']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Arquivo não enviado ou erro no upload']);
    exit;
}

$file_name = $_FILES['arquivo']['name'];
$file_tmp = $_FILES['arquivo']['tmp_name'];
$file_size = $_FILES['arquivo']['size'];

// Verificar extensão do arquivo
$allowed_extensions = ['xls', 'xlsx'];
$file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

if (!in_array($file_extension, $allowed_extensions)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Tipo de arquivo não permitido. Apenas arquivos .xls e .xlsx são aceitos.']);
    exit;
}

// Verificar tamanho do arquivo (limite de 10MB)
if ($file_size > 10 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Arquivo muito grande. O tamanho máximo permitido é 10MB.']);
    exit;
}

// Mover arquivo para diretório temporário
$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$uploaded_file = $upload_dir . uniqid() . '.' . $file_extension;
if (!move_uploaded_file($file_tmp, $uploaded_file)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar o arquivo temporariamente.']);
    exit;
}

try {
    // Processar importação
    $importador = new ImportarLeitosXLS();
    $resultado = $importador->importarArquivo($uploaded_file);
    
    // Remover arquivo temporário
    unlink($uploaded_file);
    
    // Retornar resultado
    if ($resultado['success']) {
        echo json_encode([
            'success' => true,
            'message' => "✅ Importação concluída com sucesso!\n\n" .
                        "📊 Leitos importados: " . $resultado['count']['leitos'] . "\n" .
                        "👤 Pacientes importados: " . $resultado['count']['pacientes'] . "\n" .
                        "📈 Registros de ocupação: " . $resultado['count']['ocupacoes'] . "\n" .
                        "📋 Registros detalhados: " . $resultado['count']['ocupacoes_detalhadas'] . "\n\n" .
                        "Os dados do sistema foram atualizados com as informações mais recentes do SMSRio."
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => "❌ Erro na importação:\n" . $resultado['message']
        ]);
    }
} catch (Exception $e) {
    // Remover arquivo temporário em caso de erro
    if (file_exists($uploaded_file)) {
        unlink($uploaded_file);
    }
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "❌ Erro ao processar importação:\n" . $e->getMessage()
    ]);
}
?>