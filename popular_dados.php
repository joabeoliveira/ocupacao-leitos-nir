<?php
// Página para popular dados no Supabase
require_once 'scripts/popular_dados.php';

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'popular') {
        $populator = new PopularDados();
        
        ob_start();
        $sucesso = $populator->verificarEPopular();
        $output = ob_get_clean();
        
        if ($sucesso) {
            $mensagem = "Dados populados com sucesso!\n\n" . $output;
            $tipo_mensagem = 'success';
        } else {
            $mensagem = "Erro ao popular dados:\n\n" . $output;
            $tipo_mensagem = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popular Dados - Ocupação de Leitos NIR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4><i class="fas fa-database"></i> Popular Dados no Supabase</h4>
                        <p class="mb-0">Popula o banco de dados com dados hospitalares de exemplo</p>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($mensagem)): ?>
                            <div class="alert alert-<?= $tipo_mensagem ?>" role="alert">
                                <pre style="white-space: pre-wrap; margin: 0;"><?= htmlspecialchars($mensagem) ?></pre>
                            </div>
                        <?php endif; ?>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Sobre este processo:</h6>
                            <ul class="mb-0">
                                <li>Verifica se os dados já existem no Supabase</li>
                                <li>Cria aproximadamente <strong>423 leitos</strong> em 26 especialidades conforme SMSRio</li>
                                <li>Gera <strong>150 pacientes</strong> fictícios</li>
                                <li>Popula <strong>30 dias</strong> de dados de ocupação</li>
                                <li>Cria <strong>5 usuários</strong> do sistema (admin, gestor, 3 usuários)</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle"></i> Atenção:</h6>
                            <p class="mb-0">Este processo pode demorar alguns minutos e irá adicionar dados de exemplo ao seu banco Supabase. Execute apenas uma vez ou quando quiser resetar os dados.</p>
                        </div>
                        
                        <form method="POST" id="formPopular">
                            <input type="hidden" name="action" value="popular">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg" id="btnPopular">
                                    <i class="fas fa-play"></i> Popular Dados no Supabase
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
                                </a>
                            </div>
                        </form>
                        
                        <hr>
                        
                        <h6>Dados que serão criados (conforme lista SMSRio):</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <h7><strong>UTIs e Unidades Intensivas:</strong></h7>
                                <ul class="list-unstyled ms-3">
                                    <li>• UTI ADULTO: 10 leitos</li>
                                    <li>• UTI ADULTO II: 6 leitos</li>
                                    <li>• UTI NEONATAL: 10 leitos</li>
                                    <li>• UTI PEDIATRICO: 10 leitos</li>
                                    <li>• UI NEONATAL: 20 leitos</li>
                                    <li>• UNIDADE CORONARIANA: 14 leitos</li>
                                </ul>
                                
                                <h7><strong>Clínicas:</strong></h7>
                                <ul class="list-unstyled ms-3">
                                    <li>• CLINICA MEDICA: 52 leitos</li>
                                    <li>• CLINICA - CARDIOLOGIA: 18 leitos</li>
                                    <li>• CLINICA - NEFROLOGIA: 16 leitos</li>
                                    <li>• CLINICA REFERENCIADA: 4 leitos</li>
                                    <li>• CLINICA REFERENCIADA - PED: 18 leitos</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h7><strong>Cirurgias:</strong></h7>
                                <ul class="list-unstyled ms-3">
                                    <li>• CIRURGIA GERAL: 46 leitos</li>
                                    <li>• CIR. VASCULAR: 6 leitos</li>
                                    <li>• CIRURGIA CABEÇA E PESCOÇO: 8 leitos</li>
                                    <li>• CIRURGIA PEDIATRICA: 6 leitos</li>
                                    <li>• NEUROCIRURGIA: 16 leitos</li>
                                    <li>• CIRURGICA REFERENCIADA: 10 leitos</li>
                                    <li>• CIRURGICA REF. - FEMININA: 9 leitos</li>
                                    <li>• CIRURGICA REF. - MASCULINA: 9 leitos</li>
                                </ul>
                                
                                <h7><strong>Outras Especialidades:</strong></h7>
                                <ul class="list-unstyled ms-3">
                                    <li>• GINECOLOGIA: 20 leitos</li>
                                    <li>• OBSTETRICIA: 45 leitos</li>
                                    <li>• ORTOPEDIA: 12 leitos</li>
                                    <li>• PEDIATRIA: 15 leitos</li>
                                    <li>• UROLOGIA: 15 leitos</li>
                                    <li>• TRANSPLANTE: 13 leitos</li>
                                    <li>• HOSPITAL DIA: 15 leitos</li>
                                </ul>
                                
                                <h7><strong>Total:</strong></h7>
                                <ul class="list-unstyled ms-3">
                                    <li><strong>• 423 leitos em 26 especialidades exatas da SMSRio</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        document.getElementById('formPopular').addEventListener('submit', function() {
            const btn = document.getElementById('btnPopular');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Populando dados...';
            btn.disabled = true;
        });
    </script>
</body>
</html>