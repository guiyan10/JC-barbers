<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasPeriodoFilter;
use App\Models\Agendamento;
use App\Models\Servico;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class ServicosChartWidget extends ChartWidget
{
    use HasPeriodoFilter;

    public ?string $filter = 'month';

    protected static ?int $sort = 3;

    protected ?string $maxHeight = '280px';

    public function getHeading(): string
    {
        return 'Serviços Mais Solicitados';
    }

    public function getDescription(): ?string
    {
        return 'Top 5 por atendimentos finalizados · ' . $this->getPeriodoLabel();
    }

    public function getColumnSpan(): int | array
    {
        return [
            'md' => 1,
            'xl' => 1,
        ];
    }

    protected function getData(): array
    {
        ['inicio' => $inicio, 'fim' => $fim] = $this->getPeriodo();

        $servicos = Servico::withCount([
            'agendamentos' => function ($query) use ($inicio, $fim) {
                $query->where('status', Agendamento::STATUS_FINALIZADO)
                    ->whereBetween('data_hora', [$inicio, $fim]);
            },
        ])
            ->orderByDesc('agendamentos_count')
            ->orderBy('nome')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Atendimentos',
                    'data' => $servicos->pluck('agendamentos_count')->toArray(),
                ],
            ],
            'labels' => $servicos->pluck('nome')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): RawJs
    {
        $cor = static::jsCorSerie();

        return RawJs::make(<<<JS
            {
                indexAxis: 'y',
                maintainAspectRatio: false,
                datasets: {
                    bar: {
                        backgroundColor: {$cor},
                        hoverBackgroundColor: (document.documentElement.classList.contains('dark') ? '#7fb6e2' : '#2a6293'),
                        borderWidth: 0,
                        borderRadius: 4,
                        borderSkipped: 'start',
                        maxBarThickness: 22,
                        categoryPercentage: 0.75,
                    },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        displayColors: false,
                        padding: 10,
                        cornerRadius: 6,
                        titleFont: { weight: '600' },
                        callbacks: {
                            label: (ctx) => ctx.parsed.x + (ctx.parsed.x === 1 ? ' atendimento' : ' atendimentos'),
                        },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grace: '10%',
                        grid: { display: true },
                        ticks: { precision: 0, maxTicksLimit: 5 },
                    },
                    y: {
                        grid: { display: false },
                        ticks: { autoSkip: false },
                    },
                },
            }
        JS);
    }
}
