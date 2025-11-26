<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    
    protected function getStats(): array
    {
        $userId = auth()->id();
        
        $totalRfps = \App\Models\Rfp::where('user_id', $userId)->count();
        $activeRfps = \App\Models\Rfp::where('user_id', $userId)
            ->whereIn('status', ['analyzing', 'generating', 'ready'])
            ->count();
        $completedProposals = \App\Models\Proposal::where('user_id', $userId)->count();
        $knowledgeDocs = \App\Models\KnowledgeDocument::where('user_id', $userId)->count();
        
        return [
            Stat::make('Toplam Teklif Talebi', $totalRfps)
                ->description('Tüm zamanlar')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
            Stat::make('Aktif Talepler', $activeRfps)
                ->description('İşlemde')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('warning')
                ->chart([3, 2, 5, 3, 4, 2, 3, 4]),
            Stat::make('Oluşturulan Teklifler', $completedProposals)
                ->description('Hazır teklifler')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([2, 4, 3, 5, 7, 6, 8, 9]),
            Stat::make('Bilgi Bankası', $knowledgeDocs)
                ->description('Yüklü dokümanlar')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('info')
                ->chart([1, 1, 2, 2, 3, 3, 4, 4]),
        ];
    }
}
