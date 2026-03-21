# Sistema Escolar

Aplicacao web para gestao escolar, desenvolvida em PHP com CodeIgniter 4, com foco em cadastro e relacionamento entre responsaveis e alunos.

Este projeto foi estruturado para demonstrar boas praticas de organizacao em camadas (Controller, Model, Entity, Migration, View), validacoes de negocio e experiencia de uso com feedback visual.

## Visao Geral

O sistema atende um fluxo administrativo basico:

- Cadastro de responsaveis com dados pessoais e endereco.
- Cadastro de alunos vinculados a um responsavel.
- Operacoes de listagem, criacao, edicao, visualizacao de detalhes e exclusao.
- Validacoes de formulario no backend (incluindo CPF).
- Mensagens de sessao com notificacoes visuais (Toastify).

## Stack Tecnologica

- PHP 8.1+
- CodeIgniter 4
- MySQL/MariaDB
- Composer
- Bootstrap (via tema Soft UI Dashboard)
- JavaScript (fetch API para busca de responsavel)

## Funcionalidades Implementadas

### Responsaveis

- CRUD completo de responsaveis.
- Cadastro de endereco associado.
- Validacao de CPF com regra customizada.
- Validacao de dados de endereco e e-mail unico.

### Alunos

- CRUD completo de alunos.
- Vinculo obrigatorio com responsavel.
- Busca dinamica de responsavel por nome, codigo ou CPF.
- Validacao de matricula unica.

## Arquitetura e Padroes

- Migrations versionadas para controle de esquema do banco.
- Models com callbacks para sanitizacao e geracao automatica de codigo.
- Entities para encapsular comportamento de dominio (formatacoes).
- Controllers enxutos, com validacoes e regras de fluxo.
- Views organizadas por modulo e formulario reutilizavel.

## Estrutura de Modulos

- Responsaveis: [app/Controllers/ParentsController.php](app/Controllers/ParentsController.php)
- Alunos: [app/Controllers/StudentsController.php](app/Controllers/StudentsController.php)
- Rotas: [app/Config/Routes.php](app/Config/Routes.php)
- Layout principal: [app/Views/Layouts/main.php](app/Views/Layouts/main.php)

## Como Executar Localmente

1. Instale dependencias:

```bash
composer install
```

2. Configure ambiente:

- Copie o arquivo `env` para `.env`.
- Ajuste conexao com banco em `.env`.

3. Execute migracoes:

```bash
php spark migrate
```

4. Inicie o servidor local:

```bash
php spark serve
```

5. Acesse:

- `http://localhost:8080`

## Qualidade e Boas Praticas

- Validacao de entrada no backend.
- Integridade referencial via chaves estrangeiras.
- Uso de soft delete para historico logico.
- Estrutura preparada para evolucao modular.

## Proximos Passos

- Implementar autenticacao e controle de acesso por perfil.
- Adicionar filtros e paginacao nas listagens.
- Criar testes automatizados (unitarios e integracao).
- Publicar pipeline CI para validacao automatica.

## Valor para Recrutadores

Este repositorio demonstra capacidade de:

- Construir CRUDs completos com regras de negocio.
- Trabalhar com modelagem relacional e migrations.
- Estruturar projeto PHP com padrao MVC de forma limpa.
- Evoluir UX com feedback visual e fluxos orientados ao usuario.

## Licenca

Este projeto utiliza a licenca MIT. Consulte [LICENSE](LICENSE).
