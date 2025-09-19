#!/bin/bash
set -e

echo "=== 🚀 Setup do Sistema Financeiro de Caixa ==="

# Atualizar pacotes
echo "[1/6] Atualizando pacotes..."
sudo apt-get update -y && sudo apt-get upgrade -y

# Instalar Docker
if ! command -v docker &> /dev/null
then
    echo "[2/6] Instalando Docker..."
    curl -fsSL https://get.docker.com | sh
    sudo usermod -aG docker $USER
else
    echo "[2/6] Docker já instalado."
fi

# Instalar Docker Compose
if ! command -v docker-compose &> /dev/null
then
    echo "[3/6] Instalando Docker Compose..."
    sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" \
        -o /usr/local/bin/docker-compose
    sudo chmod +x /usr/local/bin/docker-compose
else
    echo "[3/6] Docker Compose já instalado."
fi

# Instalar Git e Composer
echo "[4/6] Instalando Git e Composer..."
sudo apt-get install -y git unzip composer

# Criar diretório do projeto
echo "[5/6] Preparando diretório do projeto..."
mkdir -p ~/financeiro-caixa
cd ~/financeiro-caixa

# Copiar arquivos do projeto (se não foi clonado ainda)
if [ ! -f "docker-compose.yml" ]; then
    echo "Copie ou clone os arquivos do projeto aqui antes de continuar."
    exit 1
fi

# Subir containers
echo "[6/6] Subindo containers..."
docker-compose up -d --build

echo "=== ✅ Setup concluído! ==="
echo "Sistema rodando em http://localhost:8080"
echo "Se configurou Cloudflare Tunnel, acesse via seu domínio configurado."
