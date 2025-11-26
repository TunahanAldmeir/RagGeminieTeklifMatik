<?php

namespace App\Filament\Resources\Rfps\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RfpForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                MarkdownEditor::make('description'),
                FileUpload::make('file_path')
                    ->label('RFP Document')
                    ->required()
                    ->disk('public')
                    ->directory('rfps')
                    ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']),
                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
            ]);
    }
}
