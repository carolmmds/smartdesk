<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Client;
use App\Models\Ticket;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Clientes', Client::count()),
            Stat::make('Chamados', Ticket::count()),

            Stat::make(
                'Chamados abertos',
                Ticket::where('status', 'open')->count(),
            ),

            Stat::make(
                'Chamados fechados',
                Ticket::where('status', 'closed')->count(),
            ),

            Stat::make(
                'Alta prioridade',
                Ticket::where('priority', 'high')->count(),
            )
        ];
    }
}
