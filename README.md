# 🏫 Sistema Escolar

> Aplicação web para gestão escolar, desenvolvida em **PHP** com **CodeIgniter 4**, com foco em cadastro e relacionamento entre responsáveis e alunos.

Este projeto foi estruturado para demonstrar boas práticas de organização em camadas (Controller, Model, Entity, Migration, View), validações de negócio e experiência de uso com feedback visual.

---

## 📋 Visão Geral

O sistema atende um fluxo administrativo completo:

- 👨‍👩‍👧 Cadastro de **responsáveis** com dados pessoais e endereço.
- 🎓 Cadastro de **alunos** vinculados a um responsável.
- 👨‍🏫 Cadastro de **professores** com especialidade.
- 🏛️ Gerenciamento de **turmas**, turnos e vagas.
- 📚 Controle de **disciplinas** e carga horária.
- 📝 **Matrículas** com renovação e histórico.
- 📅 **Horários** de aula por turma.
- ✅ Controle de **frequências** por aluno e disciplina.
- 📊 Lançamento de **notas** por bimestre.
- 📄 Geração de **boletim** escolar.
- 📆 Cadastro de **eventos acadêmicos** (feriados, reuniões, provas).
- 📖 Acervo de **livros** e controle de **empréstimos** com multas.
- 🪪 Emissão de **carteirinhas** de estudante.
- 🔐 **Autenticação** com login, logout e recuperação de senha.
- 🌙 **Dark mode** com toggle persistente.
- 🔔 Notificações visuais com **Toastify**.

---

## 🛠️ Stack Tecnológica

| Tecnologia | Uso |
|---|---|
| 🐘 **PHP 8.1+** | Backend |
| ⚡ **CodeIgniter 4** | Framework MVC |
| 🗄️ **MySQL / MariaDB** | Banco de dados |
| 📦 **Composer** | Gerenciador de dependências |
| 🎨 **Bootstrap 5** | UI (tema Soft UI Dashboard) |
| 🔤 **Font Awesome 6** | Ícones |
| 🍞 **Toastify** | Notificações toast |
| 🔑 **CodeIgniter Shield** | Autenticação |

---

## ✨ Funcionalidades Implementadas

### 👨‍👩‍👧 Responsáveis
- ✏️ CRUD completo de responsáveis.
- 🏠 Cadastro de endereço associado.
- 🔍 Validação de CPF com regra customizada.
- ✉️ Validação de e-mail único.

### 🎓 Alunos
- ✏️ CRUD completo de alunos.
- 🔗 Vínculo obrigatório com responsável.
- 🔎 Busca dinâmica de responsável por nome, código ou CPF.
- 🆔 Validação de matrícula única.

### 👨‍🏫 Professores
- ✏️ CRUD completo com especialidade.
- 📧 CPF e e-mail validados.

### 🏛️ Turmas
- ✏️ CRUD com ano letivo, turno e vagas.
- 👁️ Visualização de alunos e horários da turma.
- 📅 Gerenciamento de grade horária.

### 📚 Disciplinas
- ✏️ CRUD com carga horária.

### 📝 Matrículas
- ➕ Criação vinculando aluno a turma.
- 🔄 Renovação de matrícula.
- 📋 Detalhes com status e histórico.

### ✅ Frequências
- 📊 Geração automática de registros por mês.
- ✏️ Edição de status (Presente / Falta).
- 📄 Exportação em PDF.

### 📊 Notas
- 📝 Lançamento por bimestre e disciplina.
- 💾 Salvamento em lote.

### 📄 Boletim
- 📊 Cálculo de média por disciplina.
- 📈 Percentual de frequência e situação geral.

### 📆 Calendário Acadêmico
- ✏️ CRUD de eventos com tipo e data.

### 📖 Biblioteca
- 📚 Acervo de livros com controle de cópias.
- 🔄 Empréstimos com data de vencimento.
- 💰 Multas automáticas e registro de pagamento.

### 🪪 Carteirinhas
- ✏️ CRUD com validade e status (Ativa / Inativa).

### ⚙️ Configurações
- 🏫 Área para configurações gerais do sistema.

---

## 🏗️ Arquitetura e Padrões

- 📦 **Migrations** versionadas para controle de esquema do banco.
- 🧩 **Models** com callbacks para sanitização e geração automática de código.
- 🎯 **Entities** para encapsular comportamento de domínio (formatações).
- 🎮 **Controllers** enxutos, com validações e regras de fluxo.
- 🖼️ **Views** organizadas por módulo com formulário reutilizável (`_form.php`).
- 🔒 **Autenticação** via CodeIgniter Shield com filtros de rota.

---

## 📂 Estrutura de Módulos

```
app/
├── Controllers/        # 🎮 Controladores por módulo
├── Models/             # 🧩 Modelos com regras de validação
├── Entities/           # 🎯 Entidades de domínio
├── Database/
│   └── Migrations/     # 📦 Versionamento do banco
├── Views/
│   ├── Layouts/        # 🖼️ Layout principal (main.php)
│   ├── Students/       # 🎓 Views de alunos
│   ├── Teachers/       # 👨‍🏫 Views de professores
│   ├── Parents/        # 👨‍👩‍👧 Views de responsáveis
│   ├── SchoolClasses/  # 🏛️ Views de turmas
│   ├── Disciplines/    # 📚 Views de disciplinas
│   ├── Enrollments/    # 📝 Views de matrículas
│   ├── Attendances/    # ✅ Views de frequências
│   ├── Grades/         # 📊 Views de notas
│   ├── ReportCards/    # 📄 Views de boletim
│   ├── AcademicEvents/ # 📆 Views de eventos
│   ├── Books/          # 📖 Views de livros
│   ├── Loans/          # 🔄 Views de empréstimos
│   ├── StudentCards/   # 🪪 Views de carteirinhas
│   └── Auth/           # 🔐 Views de autenticação
└── Config/
    └── Routes.php      # 🛣️ Definição de rotas
```

---

## 🚀 Como Executar Localmente

### 1️⃣ Instale dependências

```bash
composer install
```

### 2️⃣ Configure ambiente

- Copie o arquivo `env` para `.env`.
- Ajuste a conexão com banco em `.env`.

### 3️⃣ Execute migrações

```bash
php spark migrate
```

### 4️⃣ (Opcional) Popule com dados de teste

```bash
php spark db:seed
```

### 5️⃣ Inicie o servidor local

```bash
php spark serve
```

### 6️⃣ Acesse

- 🌐 `http://localhost:8080`

---

## ✅ Qualidade e Boas Práticas

- 🛡️ Validação de entrada no backend.
- 🔗 Integridade referencial via chaves estrangeiras.
- 🗑️ Uso de soft delete para histórico lógico.
- 📱 Layout **responsivo** para desktop e mobile.
- 🎨 Ações de tabela com **ícones** (editar, excluir, detalhes) via tooltips.
- 🏗️ Estrutura preparada para evolução modular.

---

## 🗺️ Próximos Passos

- [ ] 👥 Implementar controle de acesso por perfil (admin, professor, aluno).
- [ ] 🔍 Adicionar filtros e paginação nas listagens.
- [ ] 🧪 Criar testes automatizados (unitários e integração).
- [ ] 🚀 Publicar pipeline CI para validação automática.

---

## 💼 Valor para Recrutadores

Este repositório demonstra capacidade de:

- 🏗️ Construir **CRUDs completos** com regras de negócio.
- 🗄️ Trabalhar com **modelagem relacional** e migrations.
- 🧱 Estruturar projeto PHP com padrão **MVC** de forma limpa.
- 🎨 Evoluir **UX** com feedback visual e fluxos orientados ao usuário.
- 📱 Desenvolver interfaces **responsivas** e modernas.
- 🔐 Implementar **autenticação** e controle de sessão.

---

## 📜 Licença

Este projeto utiliza a licença **MIT**. Consulte [LICENSE](LICENSE).
