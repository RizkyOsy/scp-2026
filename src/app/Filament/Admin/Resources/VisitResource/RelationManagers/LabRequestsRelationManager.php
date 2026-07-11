<?php

namespace App\Filament\Admin\Resources\VisitResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LabRequestsRelationManager extends RelationManager
{
    protected static string $relationship = 'labRequests';

    protected static ?string $title = 'Permintaan Lab';

    protected static ?string $modelLabel = 'Permintaan Lab';

    protected static ?string $pluralModelLabel = 'Permintaan Lab';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('requested_by')
                    ->label('Diminta Oleh')
                    ->relationship('requestedBy', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn (): ?int => auth()->id()),

                Forms\Components\TextInput::make('test_name')
                    ->label('Nama Pemeriksaan')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'requested' => 'Requested',
                        'processing' => 'Processing',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('requested')
                    ->required(),

                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('test_name')
                    ->label('Pemeriksaan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('requestedBy.name')
                    ->label('Diminta Oleh')
                    ->default('-'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'requested' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(40)
                    ->default('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Permintaan Lab'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ]);
    }
}