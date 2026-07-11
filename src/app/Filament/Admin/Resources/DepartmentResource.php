<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DepartmentResource\Pages;
use App\Models\Department;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Poli';

    protected static ?string $modelLabel = 'Poli';

    protected static ?string $pluralModelLabel = 'Poli';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return RoleAccess::canViewMasterData();
    }

    public static function canViewAny(): bool
    {
        return RoleAccess::canViewMasterData();
    }

    public static function canCreate(): bool
    {
        return RoleAccess::admin();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::admin();
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Poli')
                    ->description('Sistem hanya menggunakan Poli Umum dan Poli Anak.')
                    ->schema([
                        Forms\Components\Select::make('name')
                            ->label('Nama Poli')
                            ->options(Department::allowedOptions())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->live()
                            ->afterStateUpdated(function (Forms\Set $set, ?string $state): void {
                                $descriptions = Department::defaultDescriptions();

                                if ($state && isset($descriptions[$state])) {
                                    $set('description', $descriptions[$state]);
                                }
                            }),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Poli')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->default('-'),

                Tables\Columns\TextColumn::make('doctors_count')
                    ->label('Jumlah Dokter')
                    ->counts('doctors')
                    ->sortable(),

                Tables\Columns\TextColumn::make('appointments_count')
                    ->label('Jumlah Appointment')
                    ->counts('appointments')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::admin()),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}