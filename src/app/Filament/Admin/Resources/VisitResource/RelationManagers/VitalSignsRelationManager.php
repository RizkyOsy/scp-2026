<?php

namespace App\Filament\Admin\Resources\VisitResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VitalSignsRelationManager extends RelationManager
{
    protected static string $relationship = 'vitalSigns';

    protected static ?string $title = 'Tanda Vital';

    protected static ?string $modelLabel = 'Tanda Vital';

    protected static ?string $pluralModelLabel = 'Tanda Vital';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('blood_pressure')
                    ->label('Tekanan Darah')
                    ->placeholder('120/80'),

                Forms\Components\TextInput::make('temperature')
                    ->label('Suhu')
                    ->numeric()
                    ->suffix('°C'),

                Forms\Components\TextInput::make('pulse')
                    ->label('Nadi')
                    ->numeric()
                    ->suffix('bpm'),

                Forms\Components\TextInput::make('weight')
                    ->label('Berat Badan')
                    ->numeric()
                    ->suffix('kg'),

                Forms\Components\TextInput::make('height')
                    ->label('Tinggi Badan')
                    ->numeric()
                    ->suffix('cm'),

                Forms\Components\Textarea::make('initial_complaint')
                    ->label('Keluhan Awal')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('blood_pressure')
                    ->label('Tekanan Darah')
                    ->default('-'),

                Tables\Columns\TextColumn::make('temperature')
                    ->label('Suhu')
                    ->suffix(' °C')
                    ->default('-'),

                Tables\Columns\TextColumn::make('pulse')
                    ->label('Nadi')
                    ->suffix(' bpm')
                    ->default('-'),

                Tables\Columns\TextColumn::make('weight')
                    ->label('BB')
                    ->suffix(' kg')
                    ->default('-'),

                Tables\Columns\TextColumn::make('height')
                    ->label('TB')
                    ->suffix(' cm')
                    ->default('-'),

                Tables\Columns\TextColumn::make('initial_complaint')
                    ->label('Keluhan Awal')
                    ->limit(50)
                    ->default('-'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Input Tanda Vital')
                    ->visible(fn (): bool => ! $this->getOwnerRecord()->vitalSign()->exists()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ]);
    }
}