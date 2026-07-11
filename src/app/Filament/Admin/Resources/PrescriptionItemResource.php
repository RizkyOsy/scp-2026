<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PrescriptionItemResource\Pages;
use App\Models\PrescriptionItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PrescriptionItemResource extends Resource
{
    protected static ?string $model = PrescriptionItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationGroup = 'Pemeriksaan';

    protected static ?string $navigationLabel = 'Item Resep';

    protected static ?string $modelLabel = 'Item Resep';

    protected static ?string $pluralModelLabel = 'Item Resep';

    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public static function canCreate(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public static function canEdit($record): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public static function canDelete($record): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Item Resep')
                    ->schema([
                        Forms\Components\Select::make('prescription_id')
                            ->label('Resep')
                            ->relationship('prescription', 'id')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('medicine_id')
                            ->label('Obat')
                            ->relationship('medicine', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('dosage')
                            ->label('Dosis')
                            ->placeholder('3x1'),

                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),

                        Forms\Components\Textarea::make('instruction')
                            ->label('Aturan Pakai')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prescription.visit.patient.name')
                    ->label('Pasien')
                    ->searchable(),

                Tables\Columns\TextColumn::make('medicine.name')
                    ->label('Obat')
                    ->searchable(),

                Tables\Columns\TextColumn::make('dosage')
                    ->label('Dosis')
                    ->default('-'),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->sortable(),

                Tables\Columns\TextColumn::make('instruction')
                    ->label('Aturan Pakai')
                    ->limit(40),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrescriptionItems::route('/'),
            'create' => Pages\CreatePrescriptionItem::route('/create'),
            'edit' => Pages\EditPrescriptionItem::route('/{record}/edit'),
        ];
    }
}