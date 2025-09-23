# Deploy no EasyPanel - Ocupação de Leitos NIR

## Pré-requisitos
- VPS com EasyPanel instalado
- Domínio configurado (opcional)
- Acesso SSH à VPS

## Configuração no EasyPanel

### 1. Criar Aplicação PHP
1. Acesse o painel do EasyPanel
2. Clique em "Create App" → "PHP"
3. Configure:
   - Nome: `ocupacao-leitos-nir`
   - Porta: `80` (ou conforme sua configuração)
   - PHP Version: `8.1` ou superior

### 2. Configurar Variáveis de Ambiente
Adicione as seguintes variáveis no EasyPanel:

```env
# Configurações do Supabase
SUPABASE_URL=https://thxgefoywjeaopdsqnfe.supabase.co
SUPABASE_ANON_KEY=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InRoeGdlZm95d2plYW9wZHNxbmZlIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTgxMTc2NzYsImV4cCI6MjA3MzY5MzY3Nn0.gIr5Cem1_HujYH9TzDCfBy6SjlbblQAgC3G9ZiVsctM

# Configurações da aplicação
APP_ENV=production
APP_DEBUG=false
APP_TIMEZONE=America/Sao_Paulo

# Configurações de sessão
SESSION_LIFETIME=1440
SESSION_SECURE=true
SESSION_HTTPONLY=true

# Configurações de upload
MAX_UPLOAD_SIZE=10M
UPLOAD_PATH=/uploads
```

### 3. Estrutura de Arquivos no Servidor
```
/app/
├── public/
│   ├── index.php
│   ├── admin/
│   ├── api/
│   └── assets/
├── config/
├── includes/
├── docs/
└── uploads/
```

### 4. Configuração do Nginx (se necessário)
```nginx
server {
    listen 80;
    server_name seu-dominio.com;
    root /app/public;
    index index.php index.html;

    # Configurações de segurança
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Logs
    access_log /var/log/nginx/nir_access.log;
    error_log /var/log/nginx/nir_error.log;

    # PHP
    location ~ \.php$ {
        fastcgi_pass php:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Assets estáticos
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Segurança - bloquear arquivos sensíveis
    location ~ /\. {
        deny all;
    }
    
    location ~* \.(env|md|sql)$ {
        deny all;
    }
}
```

## Scripts de Deploy

### 1. Script de Deploy Automático
```bash
#!/bin/bash
# deploy.sh

echo "🚀 Iniciando deploy do Sistema NIR..."

# Variáveis
APP_PATH="/app"
BACKUP_PATH="/backups"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# Criar backup
echo "📦 Criando backup..."
mkdir -p $BACKUP_PATH
tar -czf $BACKUP_PATH/nir_backup_$TIMESTAMP.tar.gz $APP_PATH

# Atualizar arquivos
echo "📂 Atualizando arquivos..."
cd $APP_PATH

# Definir permissões
echo "🔧 Configurando permissões..."
chown -R www-data:www-data $APP_PATH
chmod -R 755 $APP_PATH
chmod -R 777 $APP_PATH/uploads

# Reiniciar serviços
echo "🔄 Reiniciando serviços..."
systemctl reload nginx
systemctl reload php8.1-fpm

echo "✅ Deploy concluído!"
```

### 2. Script de Configuração Inicial
```bash
#!/bin/bash
# setup.sh

echo "⚙️ Configuração inicial do Sistema NIR..."

# Criar diretórios necessários
mkdir -p /app/uploads
mkdir -p /app/logs
mkdir -p /backups

# Permissões
chown -R www-data:www-data /app
chmod -R 755 /app
chmod -R 777 /app/uploads
chmod -R 777 /app/logs

# Configurar logs
touch /app/logs/application.log
touch /app/logs/error.log
chown www-data:www-data /app/logs/*.log

echo "✅ Configuração inicial concluída!"
```

## Configuração de Backup Automático

### 1. Script de Backup
```bash
#!/bin/bash
# backup.sh

BACKUP_DIR="/backups"
APP_DIR="/app"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=30

# Criar backup dos arquivos
tar -czf $BACKUP_DIR/files_$TIMESTAMP.tar.gz $APP_DIR

# Limpar backups antigos
find $BACKUP_DIR -name "files_*.tar.gz" -mtime +$RETENTION_DAYS -delete

echo "Backup criado: files_$TIMESTAMP.tar.gz"
```

### 2. Crontab para Backup Automático
```bash
# Editar crontab
crontab -e

# Adicionar linha para backup diário às 2h
0 2 * * * /usr/local/bin/backup.sh >> /var/log/backup.log 2>&1
```

## Monitoramento e Logs

### 1. Configuração de Logs
```php
// config/logging.php
<?php
ini_set('log_errors', 1);
ini_set('error_log', '/app/logs/error.log');

// Log personalizado da aplicação
function logApplication($message, $level = 'INFO') {
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] [$level] $message" . PHP_EOL;
    file_put_contents('/app/logs/application.log', $log_entry, FILE_APPEND | LOCK_EX);
}
?>
```

### 2. Script de Monitoramento
```bash
#!/bin/bash
# monitor.sh

# Verificar se a aplicação está respondendo
response=$(curl -s -o /dev/null -w "%{http_code}" http://localhost)

if [ $response -eq 200 ]; then
    echo "✅ Aplicação OK"
else
    echo "❌ Aplicação com problemas - HTTP $response"
    # Aqui você pode adicionar notificações (email, Slack, etc.)
fi

# Verificar uso de disco
disk_usage=$(df / | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $disk_usage -gt 85 ]; then
    echo "⚠️ Uso de disco alto: $disk_usage%"
fi
```

## SSL/HTTPS com Let's Encrypt
```bash
# Instalar Certbot
apt update
apt install certbot python3-certbot-nginx

# Obter certificado
certbot --nginx -d seu-dominio.com

# Renovação automática
echo "0 12 * * * /usr/bin/certbot renew --quiet" | crontab -
```

## Configurações de Segurança

### 1. Firewall
```bash
# UFW basic setup
ufw allow ssh
ufw allow 80
ufw allow 443
ufw enable
```

### 2. Configurações PHP para Produção
```ini
; php.ini para produção
display_errors = Off
log_errors = On
error_log = /app/logs/error.log
upload_max_filesize = 10M
post_max_size = 10M
memory_limit = 256M
max_execution_time = 30
```

## Checklist de Deploy

- [ ] VPS configurada com EasyPanel
- [ ] Aplicação PHP criada no EasyPanel
- [ ] Variáveis de ambiente configuradas
- [ ] Arquivos enviados para o servidor
- [ ] Permissões configuradas corretamente
- [ ] Nginx configurado (se necessário)
- [ ] SSL configurado
- [ ] Backup automático configurado
- [ ] Monitoramento configurado
- [ ] Teste de funcionalidade realizado

## Comandos Úteis

```bash
# Ver logs da aplicação
tail -f /app/logs/application.log

# Ver logs do Nginx
tail -f /var/log/nginx/nir_error.log

# Verificar status dos serviços
systemctl status nginx
systemctl status php8.1-fpm

# Reiniciar serviços
systemctl reload nginx
systemctl reload php8.1-fpm
```