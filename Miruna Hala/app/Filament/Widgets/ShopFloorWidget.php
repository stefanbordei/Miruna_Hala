<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Operation;
use App\Models\Worker;
use App\Models\Machine;
use App\Models\Material;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShopFloorWidget extends BaseWidget
{
    protected static ?int $sort = -1;

    protected function getStats(): array
    {
        $activeOrders = Order::whereIn('status', ['in_progress', 'waiting'])->count();
        $overdueOrders = Order::whereNotIn('status', ['done', 'shipped', 'cancelled'])
            ->where('deadline', '<', now())
            ->count();
        $activeOperations = Operation::where('status', 'in_progress')->count();
        $waitingOperations = Operation::whereIn('status', ['waiting', 'ready'])->count();
        $activeWorkers = Worker::where('active', true)->count();
        $busyWorkers = Worker::whereHas('activeOperations')->count();
        $lowStockMaterials = Material::whereColumn('quantity', '<=', 'min_stock')
            ->where('min_stock', '>', 0)
            ->count();
        $machinesInUse = Machine::where('status', 'in_use')->count();
        $totalMachines = Machine::where('status', '!=', 'offline')->count();

        $totalClients = Client::where('status', 'active')->count();
        $overdueInvoices = Invoice::where('status', 'overdue')->count();
        $unpaidTotal = Invoice::whereIn('status', ['issued', 'sent', 'overdue'])->sum('total');

        return [
            Stat::make('Clienți Activi', $totalClients)
                ->descriptionIcon('heroicon-o-building-office-2')
                ->color('info'),

            Stat::make('Comenzi Active', $activeOrders)
                ->description($overdueOrders > 0 ? "$overdueOrders depășite!" : 'pe flux')
                ->descriptionIcon($overdueOrders > 0 ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-arrow-trending-up')
                ->color($overdueOrders > 0 ? 'danger' : 'success'),

            Stat::make('Operații în Lucru', $activeOperations)
                ->description("$waitingOperations în așteptare")
                ->descriptionIcon('heroicon-o-clock')
                ->color('info'),

            Stat::make('Muncitori Ocupați', "$busyWorkers / $activeWorkers")
                ->description('activi acum')
                ->descriptionIcon('heroicon-o-user-group')
                ->color($busyWorkers < $activeWorkers * 0.5 ? 'warning' : 'success'),

            Stat::make('Utilaje în Uz', "$machinesInUse / $totalMachines")
                ->descriptionIcon('heroicon-o-cog-6-tooth')
                ->color('info'),

            Stat::make('Facturi Neîncasate', number_format($unpaidTotal, 0, ',', '.') . ' RON')
                ->description($overdueInvoices > 0 ? "$overdueInvoices restante!" : 'la zi')
                ->descriptionIcon($overdueInvoices > 0 ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-check-circle')
                ->color($overdueInvoices > 0 ? 'danger' : 'success'),

            Stat::make('Alerte Stoc', $lowStockMaterials)
                ->description('materiale sub minim')
                ->descriptionIcon('heroicon-o-exclamation-circle')
                ->color($lowStockMaterials > 0 ? 'danger' : 'success'),
        ];
    }
}
