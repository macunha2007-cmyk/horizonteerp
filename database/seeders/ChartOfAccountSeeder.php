<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | RECEITAS
        |--------------------------------------------------------------------------
        */

        $receitas = ChartOfAccount::create([
            'code' => '3',
            'name' => 'Receitas',
            'type' => 'receita',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $receitas->id,
            'code' => '3.01',
            'name' => 'Receita de Vendas',
            'type' => 'receita',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $receitas->id,
            'code' => '3.02',
            'name' => 'Receita de Serviços',
            'type' => 'receita',
            'active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | DESPESAS
        |--------------------------------------------------------------------------
        */

        $despesas = ChartOfAccount::create([
            'code' => '4',
            'name' => 'Despesas',
            'type' => 'despesa',
            'active' => true,
        ]);

        $listaDespesas = [
            'Aluguel',
            'Energia',
            'Água',
            'Internet',
            'Marketing',
            'Combustível',
            'Impostos',
            'Honorários',
            'Folha de Pagamento',
        ];

        foreach ($listaDespesas as $index => $nome) {
            ChartOfAccount::create([
                'parent_id' => $despesas->id,
                'code' => '4.' . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                'name' => $nome,
                'type' => 'despesa',
                'active' => true,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ATIVOS
        |--------------------------------------------------------------------------
        */

        $ativos = ChartOfAccount::create([
            'code' => '1',
            'name' => 'Ativos',
            'type' => 'ativo',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $ativos->id,
            'code' => '1.01',
            'name' => 'Caixa',
            'type' => 'ativo',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $ativos->id,
            'code' => '1.02',
            'name' => 'Bancos',
            'type' => 'ativo',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $ativos->id,
            'code' => '1.03',
            'name' => 'Estoque',
            'type' => 'ativo',
            'active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PASSIVOS
        |--------------------------------------------------------------------------
        */

        $passivos = ChartOfAccount::create([
            'code' => '2',
            'name' => 'Passivos',
            'type' => 'passivo',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $passivos->id,
            'code' => '2.01',
            'name' => 'Fornecedores',
            'type' => 'passivo',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $passivos->id,
            'code' => '2.02',
            'name' => 'Empréstimos',
            'type' => 'passivo',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $passivos->id,
            'code' => '2.03',
            'name' => 'Obrigações Fiscais',
            'type' => 'passivo',
            'active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PATRIMÔNIO
        |--------------------------------------------------------------------------
        */

        $patrimonio = ChartOfAccount::create([
            'code' => '5',
            'name' => 'Patrimônio Líquido',
            'type' => 'patrimonio',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $patrimonio->id,
            'code' => '5.01',
            'name' => 'Capital Social',
            'type' => 'patrimonio',
            'active' => true,
        ]);

        ChartOfAccount::create([
            'parent_id' => $patrimonio->id,
            'code' => '5.02',
            'name' => 'Lucros Acumulados',
            'type' => 'patrimonio',
            'active' => true,
        ]);
    }
}