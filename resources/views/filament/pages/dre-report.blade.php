<x-filament-panels::page>

    <div class="space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Data Inicial</label>
                <input type="date" wire:model.live="startDate" class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label class="text-sm font-medium">Data Final</label>
                <input type="date" wire:model.live="endDate" class="w-full rounded-lg border-gray-300">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-bold text-green-600">Receitas</h2>
                <p class="text-3xl font-bold mt-4">
                    R$ {{ number_format($totalReceitas, 2, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-bold text-red-600">Despesas</h2>
                <p class="text-3xl font-bold mt-4">
                    R$ {{ number_format($totalDespesas, 2, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-bold {{ $lucroLiquido >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                    Lucro Líquido
                </h2>
                <p class="text-3xl font-bold mt-4">
                    R$ {{ number_format($lucroLiquido, 2, ',', '.') }}
                </p>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4 text-green-700">Receitas por Plano de Conta</h2>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Código</th>
                        <th class="text-left py-2">Conta</th>
                        <th class="text-right py-2">Valor</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($receitasPorConta as $receita)
                        <tr class="border-b">
                            <td class="py-2">{{ $receita['code'] }}</td>
                            <td class="py-2">{{ $receita['name'] }}</td>
                            <td class="py-2 text-right">
                                R$ {{ number_format($receita['total'], 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-gray-500">
                                Nenhuma receita encontrada no período.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr class="font-bold">
                        <td colspan="2" class="py-3">Total de Receitas</td>
                        <td class="py-3 text-right">
                            R$ {{ number_format($totalReceitas, 2, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4 text-red-700">Despesas por Plano de Conta</h2>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Código</th>
                        <th class="text-left py-2">Conta</th>
                        <th class="text-right py-2">Valor</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($despesasPorConta as $despesa)
                        <tr class="border-b">
                            <td class="py-2">{{ $despesa['code'] }}</td>
                            <td class="py-2">{{ $despesa['name'] }}</td>
                            <td class="py-2 text-right">
                                R$ {{ number_format($despesa['total'], 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-gray-500">
                                Nenhuma despesa encontrada no período.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr class="font-bold">
                        <td colspan="2" class="py-3">Total de Despesas</td>
                        <td class="py-3 text-right">
                            R$ {{ number_format($totalDespesas, 2, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between text-xl font-bold">
                <span>Resultado Final</span>
                <span class="{{ $lucroLiquido >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    R$ {{ number_format($lucroLiquido, 2, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</x-filament-panels::page>