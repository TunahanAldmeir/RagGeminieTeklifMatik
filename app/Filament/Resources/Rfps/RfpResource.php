<?php

namespace App\Filament\Resources\Rfps;

use App\Filament\Resources\Rfps\Pages\CreateRfp;
use App\Filament\Resources\Rfps\Pages\EditRfp;
use App\Filament\Resources\Rfps\Pages\ListRfps;
use App\Filament\Resources\Rfps\Schemas\RfpForm;
use App\Filament\Resources\Rfps\Tables\RfpsTable;
use App\Models\Rfp;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RfpResource extends Resource
{
    protected static ?string $model = Rfp::class;

    protected static ?string $navigationLabel = 'Teklif Talepleri';
    
    protected static ?string $modelLabel = 'Teklif Talebi';
    
    protected static ?string $pluralModelLabel = 'Teklif Talepleri';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    public static function form(Schema $schema): Schema
    {
        return RfpForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RfpsTable::configure($table);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRfps::route('/'),
            'create' => CreateRfp::route('/create'),
            'edit' => EditRfp::route('/{record}/edit'),
        ];
    }
}
