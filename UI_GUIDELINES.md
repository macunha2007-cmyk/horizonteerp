# UI/UX Guidelines

## 1. Stack de Interface
- **Tailwind CSS:** Utilitário primário para estilos.
- **Livewire:** Para componentes dinâmicos e formulários complexos sem reload.
- **Alpine.js:** Para interações leves no front (modais, dropdowns, tooltips).
- **Filament v5:** Painel administrativo padrão.

## 2. Layout Padrão (Sidebar & Topbar)
- **Sidebar Esquerda:** Menu principal com ícones (Heroicons). Agrupado por Módulos.
- **Topbar:** 
  - Seletor de Empresa (Switcher) - *Essencial para Multi-empresa*.
  - Notificações e Perfil do Usuário.
  - Modo Dark/Light (opcional).

## 3. Componentes Padrão
- **Cards de KPI:** Exibir totais no topo das dashboards (Faturamento do Mês, Contas a Vencer).
- **Tabelas Filament:** Uso padrão de `TextColumn`, `SelectFilter`, `Action`.
- **Modais:** Usar `Action::make()->modal()` para ações de confirmação (Excluir, Estornar).

## 4. Feedback ao Usuário
- **Toasts:** Uso obrigatório de `Filament\Notifications\Notification` para sucesso/erro.
- **Loading States:** Botões de ação devem ficar desabilitados durante o processamento do servidor (Wire:loading).

## 5. Responsividade
- O sistema deve ser **Mobile-First** para o PDV (Ponto de Venda), permitindo uso em tablets e celulares.
- O painel administrativo deve ser otimizado para Desktop/Tablet.