# HorizonteERP - Project Vision

## 1. Visão Geral
O **HorizonteERP** é uma plataforma SaaS de gestão empresarial modular, construída em **Laravel 13**. O objetivo é fornecer uma solução robusta, escalável e adaptável para pequenas e médias empresas, permitindo a gestão de múltiplos setores (financeiro, estoque, produção) em um único ambiente, com total isolamento de dados por empresa.

## 2. Arquitetura do Sistema
- **Modelo SaaS:** Single Database (Banco Compartilhado) com isolamento lógico via `company_id` (Row-Level Tenancy).
- **Stack Tecnológico (TALL + V):**
  - **Backend:** Laravel 13 (PHP 8.3+).
  - **Frontend:** Livewire 3 + Tailwind CSS + Alpine.js.
  - **Admin Panel:** Filament v5 (para gerenciamento rápido de recursos).
  - **Database:** MySQL 8+ ou PostgreSQL.

## 3. Pilares de Design
1. **Modularidade:** O sistema é dividido em módulos independentes (Financeiro, Estoque, etc.) que podem ser ativados/desativados conforme o plano da empresa.
2. **Multi-Empresa:** Um usuário pode ter acesso a várias empresas, mas os dados nunca se misturam.
3. **Auditabilidade:** Tudo é rastreável. Quem criou, quem editou e quando.

## 4. Público-Alvo e Verticalização
O sistema base serve como um núcleo comum, com extensões específicas para:
- 🍕 **Pizzarias:** Gestão de mesas, delivery, fichas técnicas de receitas.
- 🚗 **Oficinas:** Ordem de serviço, peças, agendamento de veículos.
- 🔨 **Marcenarias:** Gestão de chapas, corte, metro linear, custo por m².
- 👗 **Lojas de Roupa:** Grade (P, M, G), Cor, Coleção.
- 🎁 **Lojas de Presentes:** Kits, personalização.