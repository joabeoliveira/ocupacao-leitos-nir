<?php
// Página inicial - Dashboard Público
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar dados para o dashboard
$dashboard_data = getDashboardData();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ocupação de Leitos NIR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="assets/css/dashboard.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hospital"></i> Ocupação de Leitos NIR
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin/login.php">Área Administrativa</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Filtros -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-filter"></i> Filtros</h5>
                    </div>
                    <div class="card-body">
                        <form id="filterForm" class="row g-3">
                            <div class="col-md-3">
                                <label for="periodo" class="form-label">Período</label>
                                <select class="form-select" id="periodo" name="periodo">
                                    <option value="hoje">Hoje</option>
                                    <option value="semana">Última Semana</option>
                                    <option value="mes" selected>Último Mês</option>
                                    <option value="trimestre">Último Trimestre</option>
                                    <option value="personalizado">Personalizado</option>
                                </select>
                            </div>
                            <div class="col-md-3" id="filtroPersonalizado" style="display: none;">
                                <label for="dataInicio" class="form-label">Data Início</label>
                                <input type="date" class="form-control" id="dataInicio" name="dataInicio">
                            </div>
                            <div class="col-md-3" id="filtroPersonalizadoFim" style="display: none;">
                                <label for="dataFim" class="form-label">Data Fim</label>
                                <input type="date" class="form-control" id="dataFim" name="dataFim">
                            </div>
                            <div class="col-md-3">
                                <label for="especialidade" class="form-label">Especialidade/Clínica</label>
                                <select class="form-select" id="especialidade" name="especialidade">
                                    <option value="">Todas</option>
                                    <option value="cir_vascular">CIR. VASCULAR</option>
                                    <option value="cirurgia_cabeca_pescoco">CIRURGIA CABEÇA E PESCOÇO</option>
                                    <option value="cirurgia_geral">CIRURGIA GERAL</option>
                                    <option value="cirurgia_pediatrica">CIRURGIA PEDIATRICA</option>
                                    <option value="cirurgica_referenciada">CIRURGICA REFERENCIADA</option>
                                    <option value="cirurgica_referenciada_feminina">CIRURGICA REFERENCIADA - FEMININA</option>
                                    <option value="cirurgica_referenciada_masculina">CIRURGICA REFERENCIADA - MASCULINA</option>
                                    <option value="clinica_cardiologia">CLINICA - CARDIOLOGIA</option>
                                    <option value="clinica_nefrologia">CLINICA - NEFROLOGIA</option>
                                    <option value="clinica_medica">CLINICA MEDICA</option>
                                    <option value="clinica_referenciada">CLINICA REFERENCIADA</option>
                                    <option value="clinica_referenciada_ped">CLINICA REFERENCIADA - PED</option>
                                    <option value="ginecologia">GINECOLOGIA</option>
                                    <option value="hospital_dia">HOSPITAL DIA</option>
                                    <option value="neurocirurgia">NEUROCIRURGIA</option>
                                    <option value="obstetricia">OBSTETRICIA</option>
                                    <option value="ortopedia">ORTOPEDIA</option>
                                    <option value="pediatria">PEDIATRIA</option>
                                    <option value="transplante">TRANSPLANTE</option>
                                    <option value="ui_neonatal">UI NEONATAL</option>
                                    <option value="unidade_coronariana">UNIDADE CORONARIANA</option>
                                    <option value="urologia">UROLOGIA</option>
                                    <option value="uti_adulto">UTI ADULTO</option>
                                    <option value="uti_adulto_ii">UTI ADULTO II</option>
                                    <option value="uti_neonatal">UTI NEONATAL</option>
                                    <option value="uti_pediatrico">UTI PEDIATRICO</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Todos</option>
                                    <option value="ocupado">Ocupados</option>
                                    <option value="livre">Livres</option>
                                    <option value="impedido">Impedidos</option>
                                    <option value="manutencao">Manutenção</option>
                                    <option value="isolamento">Isolamento</option>
                                    <option value="desinfeccao">Desinfeccão</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary mt-4">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cards de Indicadores -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Taxa Ocupação Geral</h6>
                                <h3 id="taxaGeralCard">--%</h3>
                            </div>
                            <i class="fas fa-percentage fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Capacidade Operacional</h6>
                                <h3 id="capacidadeCard">--</h3>
                            </div>
                            <i class="fas fa-bed fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Pacientes-Dia</h6>
                                <h3 id="pacientesDiaCard">--</h3>
                            </div>
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6>Leitos Impedidos</h6>
                                <h3 id="leitosImpedidosCard">--%</h3>
                            </div>
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-line"></i> Evolução da Taxa de Ocupação</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartEvolucao" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-pie"></i> Distribuição por Status</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartStatus"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Indicadores por Especialidade</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartEspecialidades" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light mt-5 py-3">
        <div class="container text-center">
            <small class="text-muted">© 2025 Sistema de Ocupação de Leitos NIR - SMSRio</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="assets/js/dashboard.js"></script>
</body>
</html>