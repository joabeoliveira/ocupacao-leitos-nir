<?php
session_start();
require_once '../config/database.php';

// Verificar se já está logado
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error_message = 'Email e senha são obrigatórios';
    } else {
        // Verificar credenciais (implementar validação real)
        if (validateUser($email, $password)) {
            $_SESSION['user_id'] = 1; // Temporário
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'admin'; // Temporário
            
            header('Location: index.php');
            exit;
        } else {
            $error_message = 'Credenciais inválidas';
        }
    }
}

function validateUser($email, $password) {
    // Validação temporária - implementar validação real com Supabase
    $valid_users = [
        'admin@smsrio.rj.gov.br' => 'admin123',
        'gestor@smsrio.rj.gov.br' => 'gestor123'
    ];
    
    return isset($valid_users[$email]) && $valid_users[$email] === $password;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Administração NIR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm mt-5">
                    <div class="card-header bg-primary text-white text-center">
                        <h4><i class="fas fa-hospital"></i> Administração NIR</h4>
                        <p class="mb-0">Sistema de Ocupação de Leitos</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error_message) ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Senha</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">
                                    Lembrar-me
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-sign-in-alt"></i> Entrar
                            </button>
                        </form>
                        
                        <hr>
                        
                        <div class="text-center">
                            <small class="text-muted">
                                <a href="../index.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left"></i> Voltar ao Dashboard Público
                                </a>
                            </small>
                        </div>
                        
                        <!-- Credenciais de teste -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <h6 class="text-muted">Credenciais de Teste:</h6>
                            <small class="text-muted">
                                <strong>Admin:</strong> admin@smsrio.rj.gov.br / admin123<br>
                                <strong>Gestor:</strong> gestor@smsrio.rj.gov.br / gestor123
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>