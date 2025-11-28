<?php

namespace App\Filament\Resources\Rfps\Tables;

use App\Services\DocumentParserService;
use App\Services\RagService;
use App\Services\RfpAnalysisService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RfpsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'analyzing', 'generating' => 'warning',
                        'ready' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('analyze')
                    ->label('Analyze')
                    ->icon('heroicon-o-magnifying-glass')
                    ->color('info')
                    ->action(function ($record, DocumentParserService $parser, RfpAnalysisService $analyzer) {
                        $record->update(['status' => 'analyzing']);
                        
                        try {
                            // 1. Parse Text
                            $parsedResult = $parser->parse($record->file_path, 'application/pdf'); // TODO: Dynamic mime
                            
                            // 2. Analyze with Gemini
                            $requirements = $analyzer->analyze($parsedResult['text']);
                            
                            $record->update([
                                'requirements' => $requirements,
                                'status' => 'ready',
                            ]);
                            
                            Notification::make()
                                ->title('RFP Analyzed')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            $record->update(['status' => 'draft']);
                            Notification::make()
                                ->title('Analysis Failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn ($record) => in_array($record->status, ['draft', 'ready'])),
                Action::make('generate')
                    ->label('Generate Proposal')
                    ->icon('heroicon-o-sparkles')
                    ->color('success')
                    ->action(function ($record, RagService $rag) {
                        $record->update(['status' => 'generating']);
                        
                        try {
                            $requirements = $record->requirements ?? [];
                            $proposalParts = [];
                            
                            foreach ($requirements as $req) {
                                // RAG Search
                                $context = $rag->search($req);
                                \Log::info("RAG Search for: {$req}", [
                                    'chunks_found' => $context->count(),
                                    'first_chunk' => $context->first()?->content ? substr($context->first()->content, 0, 200) : 'none'
                                ]);
                                // Generate Answer
                                $answer = $rag->generateAnswer($req, $context);
                                
                                $proposalParts[] = "### Requirement: $req\n\n$answer";
                            }
                            
                            $fullProposal = implode("\n\n---\n\n", $proposalParts);
                            
                            // Create new Proposal
                            $proposalCount = $record->proposals()->count() + 1;
                            \App\Models\Proposal::create([
                                'rfp_id' => $record->id,
                                'user_id' => auth()->id(),
                                'title' => "Teklif Versiyonu #{$proposalCount}",
                                'content' => $fullProposal,
                            ]);
                            
                            $record->update(['status' => 'completed']);
                            
                            Notification::make()
                                ->title('Proposal Generated')
                                ->body("Teklif Versiyonu #{$proposalCount} oluşturuldu")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            $record->update(['status' => 'ready']);
                            Notification::make()
                                ->title('Generation Failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    })
                    ->visible(fn ($record) => in_array($record->status, ['ready', 'completed'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
