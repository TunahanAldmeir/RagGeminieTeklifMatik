<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class SampleDocuments extends Widget
{
    protected string $view = 'filament.widgets.sample-documents';
    
    protected static ?int $sort = 4;
    
    protected int | string | array $columnSpan = 'full';
}
