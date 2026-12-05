# avaliacao-estoque-docker

Migração do sistema web legado **Controle de Estoque TI — ETEC** (PHP 8.2 + MySQL 8.0) para contêineres usando Docker e Docker Compose.

## Pré-requisitos
- Docker e Docker Compose instalados
- Porta `8080` livre (encerrar XAMPP/Laragon e parar contêineres antigos antes de iniciar)

## Como executar
1. Encerre serviços locais conflitantes e derrube contêineres antigos:
   ```bash
   docker compose down