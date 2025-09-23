<?php
session_start();

// Verificar se está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração - Ocupação de Leitos NIR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-hospital"></i> Admin NIR</h4>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="leitos.php"><i class="fas fa-bed"></i> Gestão de Leitos</a></li>
            <li><a href="pacientes.php"><i class="fas fa-users"></i> Pacientes</a></li>
            <li><a href="ocupacao.php"><i class="fas fa-chart-bar"></i> Ocupação Diária</a></li>
            <li><a href="relatorios.php"><i class="fas fa-file-alt"></i> Relatórios</a></li>
            <li><a href="usuarios.php"><i class="fas fa-user-cog"></i> Usuários</a></li>
            <li><a href="configuracoes.php"><i class="fas fa-cog"></i> Configurações</a></li>
            <li><a href="import.php"><i class="fas fa-upload"></i> Importar Dados</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <h1>Dashboard Administrativo</h1>
                        <p class="text-muted mb-0">Visão geral do sistema de ocupação de leitos</p>
                    </div>
                    <div class="col-auto">
                        <span class="text-muted">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_email']) ?>
                        </span>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Content -->
        <div class="container-fluid">
            <!-- Cards de resumo -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6>Total de Leitos</h6>
                                    <h3>120</h3>
                                </div>
                                <i class="fas fa-bed fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6>Leitos Ocupados</h6>
                                    <h3>89</h3>
                                </div>
                                <i class="fas fa-user-injured fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6>Taxa de Ocupação</h6>
                                    <h3>74.2%</h3>
                                </div>
                                <i class="fas fa-percentage fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6>Pacientes Hoje</h6>
                                    <h3>156</h3>
                                </div>
                                <i class="fas fa-users fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Ações Rápidas -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-bolt"></i> Ações Rápidas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="ocupacao.php?action=new" class="btn btn-primary w-100 mb-2">
                                        <i class="fas fa-plus"></i> Nova Ocupação
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="leitos.php?action=status" class="btn btn-success w-100 mb-2">
                                        <i class="fas fa-edit"></i> Atualizar Status
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="relatorios.php?type=daily" class="btn btn-info w-100 mb-2">
                                        <i class="fas fa-file-download"></i> Relatório Diário
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="import.php" class="btn btn-warning w-100 mb-2">
                                        <i class="fas fa-upload"></i> Importar Dados
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gráficos e Tabelas -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-chart-line"></i> Ocupação dos Últimos 7 Dias</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="chartOcupacao7Dias" height="100"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-list"></i> Atividades Recentes</h5>
                        </div>
                        <div class="card-body">
                            <div class="activity-item">
                                <i class="fas fa-bed text-primary"></i>
                                <div>
                                    <strong>Leito 101-A liberado</strong>
                                    <small class="text-muted d-block">há 5 minutos</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <i class="fas fa-user-plus text-success"></i>
                                <div>
                                    <strong>Novo paciente internado</strong>
                                    <small class="text-muted d-block">há 12 minutos</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <i class="fas fa-wrench text-warning"></i>
                                <div>
                                    <strong>Leito 205-B em manutenção</strong>
                                    <small class="text-muted d-block">há 1 hora</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <i class="fas fa-file-alt text-info"></i>
                                <div>
                                    <strong>Relatório mensal gerado</strong>
                                    <small class="text-muted d-block">há 2 horas</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Alertas -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-exclamation-triangle"></i> Alertas e Notificações</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Atenção:</strong> Taxa de ocupação da UTI está em 95%. Considere transferências.
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Informação:</strong> Manutenção programada dos leitos 301-310 para amanhã às 06:00.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>