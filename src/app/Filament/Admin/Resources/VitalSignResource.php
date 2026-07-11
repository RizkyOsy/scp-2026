<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VitalSignResource\Pages;
use App\Models\VitalSign;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VitalSignResource extends Resource
{
    protected static ?string $model = VitalSign::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'Pemeriksaan';

    protected static ?string $navigationLabel = 'Tanda Vital';

    protected static ?string $modelLabel = 'Tanda Vital';

    protected static ?string $pluralModelLabel = 'Tanda Vital';

    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return RoleAccess::canViewVitalSigns();
    }

    public static function canViewAny(): bool
    {
        return RoleAccess::canViewVitalSigns();
    }

    public static function canCreate(): bool
    {
        return RoleAccess::canManageVitalSigns();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::canManageVitalSigns();
    }

    public static function canDelete($record): bool
    {
        return RoleAccess::admin();
    }

    public static function canDeleteAny(): bool
    {
        return RoleAccess::admin();
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = RoleAccess::user();

        if ($user?->hasRole('doctor') && $user->doctor) {
            return $query->whereHas('visit', function (Builder $visitQuery) use ($user): void {
                $visitQuery->where('doctor_id', $user->doctor->id);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Tanda Vital')
                    ->schema([
                        Forms\Components\Select::make('visit_id')
                            ->label('Kunjungan')
                            ->relationship('visit', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('blood_pressure')
                            ->label('Tekanan Darah')
                            ->placeholder('120/80')
                            ->maxLength(255),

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
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('visit.patient.name')
                    ->label('Pasien')
                    ->searchable(),

                Tables\Columns\TextColumn::make('visit.visit_date')
                    ->label('Tanggal Kunjungan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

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
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::canManageVitalSigns()),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn (): bool => RoleAccess::admin()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn (): bool => RoleAccess::admin()),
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
            'index' => Pages\ListVitalSigns::route('/'),
            'create' => Pages\CreateVitalSign::route('/create'),
            'edit' => Pages\EditVitalSign::route('/{record}/edit'),
        ];
    }
}