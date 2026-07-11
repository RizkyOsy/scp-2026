<?php

namespace App\Filament\Admin\Resources\VisitResource\RelationManagers;

use App\Models\Doctor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MedicalRecordsRelationManager extends RelationManager
{
    protected static string $relationship = 'medicalRecords';

    protected static ?string $title = 'Catatan Medis';

    protected static ?string $modelLabel = 'Catatan Medis';

    protected static ?string $pluralModelLabel = 'Catatan Medis';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('doctor_id')
                    ->label('Dokter')
                    ->relationship('doctor', 'specialization')
                    ->getOptionLabelFromRecordUsing(fn (Doctor $record): string => ($record->user?->name ?? 'Tanpa User') . ' - ' . $record->specialization)
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'final' => 'Final',
                    ])
                    ->default('draft')
                    ->required(),

                Forms\Components\TextInput::make('diagnosis')
                    ->label('Diagnosis')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('subjective')
                    ->label('Subjective')
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('objective')
                    ->label('Objective')
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('assessment')
                    ->label('Assessment')
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('plan')
                    ->label('Plan')
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('action')
                    ->label('Tindakan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('doctor.user.name')
                    ->label('Dokter')
                    ->default('-'),

                Tables\Columns\TextColumn::make('diagnosis')
                    ->label('Diagnosis')
                    ->searchable()
                    ->limit(40)
                    ->default('-'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'final' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Input Catatan Medis')
                    ->visible(fn (): bool => ! $this->getOwnerRecord()->medicalRecord()->exists()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ]);
    }
}