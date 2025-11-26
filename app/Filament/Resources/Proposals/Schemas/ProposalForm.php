<?php

namespace App\Filament\Resources\Proposals\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProposalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('rfp_id')
                    ->label('İhale')
                    ->relationship('rfp', 'title')
                    ->required()
                    ->searchable(),
                TextInput::make('title')
                    ->label('Teklif Başlığı')
                    ->required()
                    ->maxLength(255),
                MarkdownEditor::make('content')
                    ->label('Teklif İçeriği')
                    ->columnSpanFull(),
                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
            ]);
    }
}
