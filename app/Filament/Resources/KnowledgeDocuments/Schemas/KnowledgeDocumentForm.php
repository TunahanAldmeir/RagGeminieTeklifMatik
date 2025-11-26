<?php

namespace App\Filament\Resources\KnowledgeDocuments\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KnowledgeDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('file_path')
                    ->label('Document')
                    ->required()
                    ->disk('public')
                    ->directory('knowledge-documents')
                    ->acceptedFileTypes(['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']),
                Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
                Hidden::make('file_type')
                    ->default('pdf'), // Placeholder, should be dynamic or extracted
            ]);
    }
}
