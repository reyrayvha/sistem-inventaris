# Panduan Deployment Produksi (VPS Ubuntu)

## 1. Spesifikasi Server & Keamanan Dasar

- **OS:** Ubuntu Server 22.04 / 24.04 LTS
- **User:** Non-root user (`deploy`) dengan akses `sudo`, autentikasi SSH Key, dan `PermitRootLogin no`.
- **Firewall (UFW):** Hanya membuka port `22` (SSH), `80` (HTTP), dan `443` (HTTPS). Database MariaDB terisolasi di jaringan internal Docker.

## 2. Instalasi Awal di VPS

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y git nginx certbot python3-certbot-nginx ufw
curl -fsSL [https://get.docker.com](https://get.docker.com) | sudo sh
sudo usermod -aG docker $USER

sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw --force enable
```
