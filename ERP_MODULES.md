
---

### 4. 📄 `ERP_MODULES.md`

```markdown
# ERP Modules Structure

## 1. Core Modules (Base do Sistema)
Essenciais para o funcionamento de qualquer empresa:
- **Auth & Users:** Gestão de usuários, permissões (Roles/Permissions), login seguro.
- **Companies:** Configuração da empresa (CNPJ, Logo, Dados Fiscais).
- **Catalog:** Produtos, Categorias, Unidades de Medida, Marcas.
- **People:** Clientes, Fornecedores, Vendedores (CRUD unificado).

## 2. Operational Modules
- **Stock (Estoque):**
  - Movimentações (Entrada/Saída).
  - Ajuste de Estoque.
  - Alerta de Estoque Mínimo.
  - Inventário Periódico.
- **Financial (Financeiro):**
  - Contas a Pagar / Contas a Receber.
  - Fluxo de Caixa (Cashflow).
  - Conciliação Bancária.
  - Geração de Boletos/Pix.
- **Sales (Vendas/PDV):**
  - Frente de Caixa (PDV) simples e robusta.
  - Orçamentos e Pedidos de Venda.
  - NF-e / NFC-e (Integração futura).

## 3. Industry Specific Modules (Módulos de Nicho)
Estes módulos são ativados via configurações da empresa:

### 🍕 Módulo Pizzaria
- **Mesas/Mapa:** Status visual das mesas (Livre, Ocupada, Conta).
- **Ficha Técnica:** Custo de cada ingrediente por pizza (ex: 30% da pizza é Mussarela).
- **Comandas:** Abertura e fechamento de comandas.

### 🔨 Módulo Marcenaria
- **Gestão de Chapas:** Controle de chapas inteiras vs. retalhos.
- **Cálculo de Metro Quadrado (m²):** Preço automático baseado na área cortada.
- **Unidades:** Suporte nativo a "Chapa", "Metro Linear (ML)".

### 🚗 Módulo Oficina
- **Ordem de Serviço (OS):** Rastreamento do veículo na oficina (Aguardando, Em Reparo, Pronto).
- **Checklist:** Fotos e itens verificados na entrada do veículo.

### 👗 Módulo Vestuário
- **Grade e Cor:** Variações de produto (Camiseta P Azul, Camiseta M Vermelha).
- **Coleções:** Agrupamento sazonal de produtos.

## Regras Financeiras
- Nunca deletar lançamentos
- Estorno deve gerar lançamento reverso
- Fechamento mensal deve bloquear edição
- Toda movimentação deve possuir rastreabilidade