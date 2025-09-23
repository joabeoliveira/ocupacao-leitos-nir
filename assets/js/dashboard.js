// Dashboard JavaScript - Ocupação de Leitos NIR

class DashboardNIR {
    constructor() {
        this.charts = {};
        this.data = {};
        this.filters = {};
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.loadDashboardData();
    }
    
    setupEventListeners() {
        // Filtros
        const filterForm = document.getElementById('filterForm');
        if (filterForm) {
            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.applyFilters();
            });
        }
        
        // Filtro personalizado
        const periodoSelect = document.getElementById('periodo');
        if (periodoSelect) {
            periodoSelect.addEventListener('change', (e) => {
                this.toggleCustomDateFilter(e.target.value);
            });
        }
        
        // Auto-atualização a cada 5 minutos
        setInterval(() => {
            this.loadDashboardData();
        }, 300000);
    }
    
    async loadDashboardData() {
        try {
            this.showLoading();
            
            const response = await fetch('api/dashboard.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(this.filters)
            });
            
            if (!response.ok) {
                throw new Error('Erro ao carregar dados');
            }
            
            this.data = await response.json();
            this.updateDashboard();
            
        } catch (error) {
            console.error('Erro ao carregar dashboard:', error);
            this.showError('Erro ao carregar dados do dashboard');
        } finally {
            this.hideLoading();
        }
    }
    
    updateDashboard() {
        this.updateIndicators();
        this.updateCharts();
    }
    
    updateIndicators() {
        const indicators = this.data.indicadores || {};
        
        // Atualizar cards de indicadores
        this.updateCard('taxaGeralCard', indicators.taxa_ocupacao_geral, '%');
        this.updateCard('capacidadeCard', indicators.capacidade_operacional, '');
        this.updateCard('pacientesDiaCard', indicators.pacientes_dia, '');
        this.updateCard('leitosImpedidosCard', indicators.porcentagem_leitos_impedidos, '%');
    }
    
    updateCard(elementId, value, suffix = '') {
        const element = document.getElementById(elementId);
        if (element && value !== undefined) {
            element.textContent = this.formatNumber(value) + suffix;
            element.classList.add('fade-in');
        }
    }
    
    updateCharts() {
        this.createEvolutionChart();
        this.createStatusChart();
        this.createSpecialtyChart();
    }
    
    createEvolutionChart() {
        const ctx = document.getElementById('chartEvolucao');
        if (!ctx) return;
        
        // Destruir gráfico anterior se existir
        if (this.charts.evolucao) {
            this.charts.evolucao.destroy();
        }
        
        const evolucaoData = this.data.evolucao || [];
        const labels = evolucaoData.map(item => this.formatDate(item.data));
        
        this.charts.evolucao = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Taxa Geral',
                        data: evolucaoData.map(item => item.taxa_geral),
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Taxa Operacional',
                        data: evolucaoData.map(item => item.taxa_operacional),
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Taxa Ajustada',
                        data: evolucaoData.map(item => item.taxa_ajustada),
                        borderColor: '#fd7e14',
                        backgroundColor: 'rgba(253, 126, 20, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + '%';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Período'
                        }
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Taxa de Ocupação (%)'
                        },
                        min: 0,
                        max: 100
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    }
    
    createStatusChart() {
        const ctx = document.getElementById('chartStatus');
        if (!ctx) return;
        
        if (this.charts.status) {
            this.charts.status.destroy();
        }
        
        const statusData = this.data.distribuicao_status || {};
        
        this.charts.status = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Ocupados', 'Livres', 'Impedidos', 'Manutenção'],
                datasets: [{
                    data: [
                        statusData.ocupados || 0,
                        statusData.livres || 0,
                        statusData.impedidos || 0,
                        statusData.manutencao || 0
                    ],
                    backgroundColor: [
                        '#dc3545',
                        '#28a745',
                        '#ffc107',
                        '#6c757d'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed * 100) / total).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
    
    createSpecialtyChart() {
        const ctx = document.getElementById('chartEspecialidades');
        if (!ctx) return;
        
        if (this.charts.especialidades) {
            this.charts.especialidades.destroy();
        }
        
        const especialidadesData = this.data.especialidades || [];
        
        this.charts.especialidades = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: especialidadesData.map(item => item.especialidade),
                datasets: [
                    {
                        label: 'Total de Leitos',
                        data: especialidadesData.map(item => item.total_leitos),
                        backgroundColor: 'rgba(108, 117, 125, 0.7)',
                        borderColor: '#6c757d',
                        borderWidth: 1
                    },
                    {
                        label: 'Leitos Ocupados',
                        data: especialidadesData.map(item => item.ocupados),
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: '#dc3545',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            afterLabel: function(context) {
                                if (context.datasetIndex === 1) {
                                    const item = especialidadesData[context.dataIndex];
                                    return 'Taxa: ' + item.taxa_ocupacao + '%';
                                }
                                return '';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Especialidades'
                        }
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Número de Leitos'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    applyFilters() {
        const form = document.getElementById('filterForm');
        const formData = new FormData(form);
        
        this.filters = {
            periodo: formData.get('periodo'),
            especialidade: formData.get('especialidade'),
            status: formData.get('status'),
            dataInicio: formData.get('dataInicio'),
            dataFim: formData.get('dataFim')
        };
        
        this.loadDashboardData();
    }
    
    toggleCustomDateFilter(periodo) {
        const filtroPersonalizado = document.getElementById('filtroPersonalizado');
        const filtroPersonalizadoFim = document.getElementById('filtroPersonalizadoFim');
        
        if (periodo === 'personalizado') {
            filtroPersonalizado.style.display = 'block';
            filtroPersonalizadoFim.style.display = 'block';
            
            // Definir data padrão (30 dias atrás até hoje)
            const hoje = new Date();
            const trintaDiasAtras = new Date();
            trintaDiasAtras.setDate(hoje.getDate() - 30);
            
            document.getElementById('dataInicio').value = trintaDiasAtras.toISOString().split('T')[0];
            document.getElementById('dataFim').value = hoje.toISOString().split('T')[0];
        } else {
            filtroPersonalizado.style.display = 'none';
            filtroPersonalizadoFim.style.display = 'none';
        }
    }
    
    formatNumber(value) {
        if (value === null || value === undefined) return '--';
        return new Intl.NumberFormat('pt-BR').format(value);
    }
    
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('pt-BR', { 
            day: '2-digit', 
            month: '2-digit' 
        });
    }
    
    showLoading() {
        document.body.classList.add('loading');
    }
    
    hideLoading() {
        document.body.classList.remove('loading');
    }
    
    showError(message) {
        // Implementar sistema de notificações
        console.error(message);
        
        // Placeholder para notificação visual
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger position-fixed top-0 end-0 m-3';
        alert.style.zIndex = '9999';
        alert.textContent = message;
        
        document.body.appendChild(alert);
        
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }
}

// Inicializar dashboard quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    window.dashboardNIR = new DashboardNIR();
});

// Utility functions globais
window.NIRUtils = {
    formatPercent: (value) => {
        return new Intl.NumberFormat('pt-BR', {
            style: 'percent',
            minimumFractionDigits: 1,
            maximumFractionDigits: 1
        }).format(value / 100);
    },
    
    formatNumber: (value) => {
        return new Intl.NumberFormat('pt-BR').format(value);
    },
    
    formatDate: (dateString) => {
        const date = new Date(dateString);
        return date.toLocaleDateString('pt-BR');
    }
};