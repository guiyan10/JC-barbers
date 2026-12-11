<?php

namespace App\Filament\Widgets\Concerns;

use Carbon\Carbon;

/**
 * Filtro de período compartilhado pelos gráficos do dashboard
 * (usa o seletor nativo de filtros do ChartWidget do Filament).
 * A classe que usa o trait define `public ?string $filter = 'month';`.
 */
trait HasPeriodoFilter
{
    protected function getFilters(): ?array
    {
        return [
            'today' => 'Hoje',
            'week' => 'Esta semana',
            'month' => 'Este mês',
            'quarter' => 'Este trimestre',
        ];
    }

    protected function getPeriodoLabel(): string
    {
        return $this->getFilters()[$this->filter ?? 'month'] ?? 'Este mês';
    }

    /**
     * @return array{inicio: Carbon, fim: Carbon}
     */
    protected function getPeriodo(): array
    {
        return match ($this->filter ?? 'month') {
            'today' => [
                'inicio' => Carbon::today()->startOfDay(),
                'fim' => Carbon::today()->endOfDay(),
            ],
            'week' => [
                'inicio' => Carbon::now()->startOfWeek(),
                'fim' => Carbon::now()->endOfWeek(),
            ],
            'quarter' => [
                'inicio' => Carbon::now()->startOfQuarter(),
                'fim' => Carbon::now()->endOfQuarter(),
            ],
            default => [
                'inicio' => Carbon::now()->startOfMonth(),
                'fim' => Carbon::now()->endOfMonth(),
            ],
        };
    }

    /**
     * Cor das marcas do gráfico conforme o tema (validada contra a superfície
     * de cada modo: #3475aa no claro, #5a9fd6 no escuro — mesma família do azul da marca).
     * O Filament recria o gráfico ao trocar de tema, então avaliar no init basta.
     */
    protected static function jsCorSerie(): string
    {
        return "(document.documentElement.classList.contains('dark') ? '#5a9fd6' : '#3475aa')";
    }
}
