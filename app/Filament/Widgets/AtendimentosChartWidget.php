<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HasPeriodoFilter;
use App\Models\Agendamento;
use Carbon\Carbon;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class AtendimentosChartWidget extends ChartWidget
{
    use HasPeriodoFilter;

    public ?string $filter = 'month';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '280px';

    public function getHeading(): string
    {
        return 'Atendimentos por Período';
    }

    public function getDescription(): ?string
    {
        $total = array_sum($this->getCachedData()['datasets'][0]['data'] ?? []);

        return $total . ' ' . ($total === 1 ? 'atendimento finalizado' : 'atendimentos finalizados') . ' · ' . $this->getPeriodoLabel();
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

        $labels = [];
        $data = [];

        if (($this->filter ?? 'month') === 'today') {
            // Hoje: agrupa por hora dentro do expediente
            for ($hora = 8; $hora < 20; $hora++) {
                $inicioHora = $inicio->copy()->setTime($hora, 0);
                $labels[] = sprintf('%02dh', $hora);
                $data[] = $this->contarFinalizados($inicioHora, $inicioHora->copy()->endOfHour());
            }
        } elseif ($inicio->diffInDays($fim) > 31) {
            // Trimestre: agrupa por semana
            $semana = $inicio->copy()->startOfWeek();

            while ($semana->lte($fim)) {
                // Recorta a 1ª e a última semana para não contar dias fora do período
                $inicioSemana = $semana->copy()->max($inicio);
                $fimSemana = $semana->copy()->endOfWeek()->min($fim);
                $labels[] = $inicioSemana->format('d/m');
                $data[] = $this->contarFinalizados($inicioSemana, $fimSemana);
                $semana->addWeek();
            }
        } else {
            // Semana / mês: agrupa por dia
            $dia = $inicio->copy();

            while ($dia->lte($fim)) {
                $labels[] = $dia->format('d/m');
                $data[] = $this->contarFinalizados($dia->copy()->startOfDay(), $dia->copy()->endOfDay());
                $dia->addDay();
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Atendimentos finalizados',
                    'data' => $data,
                    'fill' => 'origin',
                    'tension' => 0.35,
                    'cubicInterpolationMode' => 'monotone',
                ],
            ],
            'labels' => $labels,
        ];
    }

    /**
     * Intervalos que ainda não começaram ficam vazios (null), para a linha
     * terminar em "agora" em vez de despencar para zero nos dias futuros.
     */
    protected function contarFinalizados(Carbon $inicio, Carbon $fim): ?int
    {
        if ($inicio->isFuture()) {
            return null;
        }

        return Agendamento::where('status', Agendamento::STATUS_FINALIZADO)
            ->whereBetween('data_hora', [$inicio, $fim])
            ->count();
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): RawJs
    {
        $cor = static::jsCorSerie();

        return RawJs::make(<<<JS
            {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                datasets: {
                    line: {
                        borderColor: {$cor},
                        borderWidth: 2,
                        pointBackgroundColor: {$cor},
                        pointBorderColor: 'transparent',
                        pointRadius: (ctx) => (ctx.chart.data.labels.length <= 14 ? 4 : 0),
                        pointHoverRadius: 6,
                        pointHoverBorderWidth: 2,
                        pointHoverBorderColor: (document.documentElement.classList.contains('dark') ? '#171717' : '#ffffff'),
                        backgroundColor: (document.documentElement.classList.contains('dark') ? 'rgba(90, 159, 214, 0.16)' : 'rgba(52, 117, 170, 0.12)'),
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
                            label: (ctx) => ctx.parsed.y + (ctx.parsed.y === 1 ? ' atendimento' : ' atendimentos'),
                        },
                    },
                },
                scales: {
                    x: {
                        ticks: { maxRotation: 0, autoSkipPadding: 12 },
                    },
                    y: {
                        beginAtZero: true,
                        grace: '10%',
                        ticks: { precision: 0, maxTicksLimit: 5 },
                    },
                },
            }
        JS);
    }
}
