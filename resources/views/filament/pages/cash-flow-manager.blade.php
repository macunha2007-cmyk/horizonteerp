<x-filament-panels::page>

<style>
    .fluxo-wrap { display: flex; flex-direction: column; gap: 24px; }
    .fluxo-title { font-size: 28px; font-weight: 800; margin-bottom: 4px; }
    .fluxo-subtitle { color: #6b7280; font-size: 15px; }

    .fluxo-cards,
    .indicadores-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .fluxo-card {
        border-radius: 18px;
        padding: 24px;
        color: white;
        box-shadow: 0 10px 25px rgba(0,0,0,.12);
        min-height: 145px;
    }

    .green { background: linear-gradient(135deg, #16a34a, #22c55e); }
    .red { background: linear-gradient(135deg, #dc2626, #ef4444); }
    .blue { background: linear-gradient(135deg, #2563eb, #3b82f6); }
    .orange { background: linear-gradient(135deg, #f97316, #fb923c); }
    .purple { background: linear-gradient(135deg, #7c3aed, #a855f7); }
    .gray { background: linear-gradient(135deg, #374151, #6b7280); }

    .fluxo-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .fluxo-label {
        font-size: 13px;
        text-transform: uppercase;
        opacity: .85;
        letter-spacing: .04em;
    }

    .fluxo-value {
        font-size: 30px;
        font-weight: 800;
        margin-top: 12px;
    }

    .fluxo-desc {
        font-size: 13px;
        margin-top: 10px;
        opacity: .9;
    }

    .fluxo-icon { font-size: 42px; }

    .fluxo-box {
        background: white;
        border-radius: 18px;
        padding: 24px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 20px rgba(0,0,0,.06);
    }

    .linha {
        display: flex;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 15px;
    }

    .linha:last-child {
        border-bottom: none;
        font-size: 18px;
        font-weight: 800;
    }

    @media (max-width: 900px) {
        .fluxo-cards,
        .indicadores-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="fluxo-wrap">

    <div>
        <div class="fluxo-title">Fluxo de Caixa Gerencial</div>
        <div class="fluxo-subtitle">
            Visão clara das entradas, saídas e saldo projetado da empresa.
        </div>
    </div>

    <div class="fluxo-cards">

        <div class="fluxo-card green">
            <div class="fluxo-card-top">
                <div>
                    <div class="fluxo-label">Contas a Receber</div>
                    <div class="fluxo-value">R$ {{ number_format($this->receber, 2, ',', '.') }}</div>
                    <div class="fluxo-desc">Valores pendentes de recebimento</div>
                </div>
                <div class="fluxo-icon">💰</div>
            </div>
        </div>

        <div class="fluxo-card red">
            <div class="fluxo-card-top">
                <div>
                    <div class="fluxo-label">Contas a Pagar</div>
                    <div class="fluxo-value">R$ {{ number_format($this->pagar, 2, ',', '.') }}</div>
                    <div class="fluxo-desc">Compromissos financeiros pendentes</div>
                </div>
                <div class="fluxo-icon">💸</div>
            </div>
        </div>

        <div class="fluxo-card blue">
            <div class="fluxo-card-top">
                <div>
                    <div class="fluxo-label">Saldo Projetado</div>
                    <div class="fluxo-value">R$ {{ number_format($this->saldoProjetado, 2, ',', '.') }}</div>
                    <div class="fluxo-desc">Receber menos pagar</div>
                </div>
                <div class="fluxo-icon">📈</div>
            </div>
        </div>

    </div>

    <div class="fluxo-box">
        <h2 style="font-size: 22px; font-weight: 800; margin-bottom: 16px;">
            Indicadores do Mês
        </h2>

        <div class="indicadores-grid">

            <div class="fluxo-card purple">
                <div class="fluxo-label">Faturamento do Mês</div>
                <div class="fluxo-value">R$ {{ number_format($this->faturamentoMes, 2, ',', '.') }}</div>
                <div class="fluxo-desc">Total previsto no mês atual</div>
            </div>

            <div class="fluxo-card green">
                <div class="fluxo-label">Recebido no Mês</div>
                <div class="fluxo-value">R$ {{ number_format($this->recebidoMes, 2, ',', '.') }}</div>
                <div class="fluxo-desc">Valores já recebidos</div>
            </div>

            <div class="fluxo-card red">
                <div class="fluxo-label">Pago no Mês</div>
                <div class="fluxo-value">R$ {{ number_format($this->pagoMes, 2, ',', '.') }}</div>
                <div class="fluxo-desc">Despesas já pagas</div>
            </div>

            <div class="fluxo-card blue">
                <div class="fluxo-label">Lucro do Mês</div>
                <div class="fluxo-value">R$ {{ number_format($this->lucroMes, 2, ',', '.') }}</div>
                <div class="fluxo-desc">Recebido menos pago</div>
            </div>

            <div class="fluxo-card orange">
                <div class="fluxo-label">Recebimentos Vencidos</div>
                <div class="fluxo-value">{{ $this->contasReceberVencidas }}</div>
                <div class="fluxo-desc">Contas a receber em atraso</div>
            </div>

            <div class="fluxo-card gray">
                <div class="fluxo-label">Pagamentos Vencidos</div>
                <div class="fluxo-value">{{ $this->contasPagarVencidas }}</div>
                <div class="fluxo-desc">Contas a pagar em atraso</div>
            </div>

        </div>
    </div>

    <div class="fluxo-box">
        <h2 style="font-size: 22px; font-weight: 800; margin-bottom: 12px;">
            Resumo Financeiro
        </h2>

        <div class="linha">
            <span>Total a Receber</span>
            <strong style="color:#16a34a;">R$ {{ number_format($this->receber, 2, ',', '.') }}</strong>
        </div>

        <div class="linha">
            <span>Total a Pagar</span>
            <strong style="color:#dc2626;">R$ {{ number_format($this->pagar, 2, ',', '.') }}</strong>
        </div>

        <div class="linha">
            <span>Resultado Projetado</span>
            <strong style="color:#2563eb;">R$ {{ number_format($this->saldoProjetado, 2, ',', '.') }}</strong>
        </div>
    </div>

</div>

</x-filament-panels::page>