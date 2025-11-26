<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class OnboardingGuide extends Widget
{
    protected string $view = 'filament.widgets.onboarding-guide';
    
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 2; // Show at the very top
}
