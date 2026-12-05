# avaliacao-estoque-docker

Sistema web de **Controle de Estoque TI** (PHP 8.2 + Apache e MySQL 8.0) adaptado para rodar em contêineres com Docker e Docker Compose.

## Arquivos do projeto
- `banco.sql`: cria o banco `db_estoque_ti`, a tabela `equipamentos` e insere 3 registros iniciais.
- `config.php`: configura a conexão PDO usando o serviço `db` da rede do Docker Compose e variáveis de ambiente.
- `index.php`: exibe a interface de cadastro e listagem dos equipamentos no banco de dados.
- `Dockerfile`: gera a imagem PHP 8.2 com Apache e habilita as extensões `mysqli`, `pdo` e `pdo_mysql`.
- `docker-compose.yml`: define os serviços `web` (porta `8080:80`) e `db` (MySQL 8.0, importação inicial via `/docker-entrypoint-initdb.d/banco.sql` e volume persistente).

## Como executar
1. Encerre serviços locais conflitantes (como XAMPP/Laragon) e derrube contêineres antigos:
   ```bash
   docker compose down
