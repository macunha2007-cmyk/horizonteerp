# Database Rules & Conventions

## 1. Nomenclatura

- **Tabelas:** plural, snake_case (`product_sales`, `stock_movements`)
- **Foreign Keys:** singular_id (`company_id`, `user_id`)
- **Booleanos:** prefixo `is_` ou `has_`

---

## 2. Colunas Padrão

Toda tabela transacional deve possuir:

```php
$table->id();

$table->foreignId('company_id')
    ->constrained()
    ->restrictOnDelete()
    ->index();

$table->timestamps();

$table->softDeletes();

$table->foreignId('created_by')
    ->nullable()
    ->constrained('users')
    ->nullOnDelete();

$table->foreignId('updated_by')
    ->nullable()
    ->constrained('users')
    ->nullOnDelete();
```

---

## 3. Valores Monetários

- Nunca usar FLOAT
- Nunca usar DOUBLE
- Sempre usar:

```php
$table->decimal('amount', 15, 2);
```

- Valores financeiros críticos podem ser armazenados em centavos internamente

---

## 4. Estoque

- Nunca alterar estoque diretamente
- Estoque deve ser calculado via movimentações
- Toda movimentação deve possuir:
  - tipo
  - origem
  - usuário
  - timestamp
  - company_id

---

## 5. Índices Obrigatórios

Toda tabela deve indexar:

- company_id
- created_at
- status
- foreign keys
- campos usados em filtros

---

## 6. Regras Críticas

### Nunca:
- deletar financeiro fisicamente
- usar cascade delete em financeiro
- alterar saldo diretamente
- misturar dados entre empresas

### Sempre:
- usar transactions
- usar auditoria
- usar soft delete
- usar eager loading