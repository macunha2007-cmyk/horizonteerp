# ERP Rules & Coding Standards

## 1. Princípios SOLID
Todo o código deve seguir rigorosamente os princípios SOLID:
- **S**ingle Responsibility: Classes devem fazer uma única coisa.
- **O**pen/Closed: Aberto para extensão, fechado para modificação.
- **L**iskov Substitution: Subclasses devem ser substituíveis pela classe base.
- **I**nterface Segregation: Interfaces pequenas e específicas.
- **D**ependency Inversion: Depender de abstrações, não de implementações.

## 2. Estrutura de Código (Arquitetura)
- **Controllers:** Apenas roteamento e retorno de view/componentes. Sem lógica de negócio.
- **Action Classes:** Toda regra de negócio (ex: `CreateSaleAction`, `CloseMonthAction`) deve estar em `app/Actions`.
- **Services:** Serviços reutilizáveis para integrações externas ou lógica complexa.
- **DTOs (Data Transfer Objects):** Usar classes tipadas para entrada/saída de dados complexos.

## 3. Padrão Multi-Empresa (Tenancy)
- **Regra de Ouro:** Nenhuma query ao banco pode faltar o escopo da empresa.
- **Trait `BelongsToCompany`:** Obrigatório em todos os Models transacionais (Produtos, Vendas, Financeiro).
- **Middleware `Tenancy`:** Injeta automaticamente a `company_id` ativa na requisição.

## 4. Auditoria e Segurança
- **Logs:** Todo `save`, `update` ou `delete` em tabelas críticas deve gerar um registro na tabela `audit_logs`.
- **Soft Deletes:** Usado apenas para cadastros (Clientes, Produtos). Transações financeiras NUNCA são deletadas, apenas "Estornadas" ou "Canceladas".
- **Validação:** Todas as validações devem ser `FormRequest` classes, não no Controller.

## 5. Performance
- **N+1 Queries:** Uso obrigatório de `with()` (Eager Loading) nos relacionamentos do Filament/Controllers.
- **Índices:** Toda coluna usada em `where`, `join` ou `order by` deve ter índice no banco.

## Auditoria Imutável
- Logs financeiros nunca podem ser alterados
- Toda alteração crítica deve gerar evento de auditoria
- Exclusões financeiras devem virar cancelamento lógico
- Auditoria deve armazenar:
  - before
  - after
  - IP
  - user_agent
  - usuário
  - company_id