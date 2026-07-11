<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PrescriptionResource\Pages;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PrescriptionResource extends Resource
{
    protected static ?string $model = Prescription::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Pemeriksaan';

    protected static ?string $navigationLabel = 'Resep';

    protected static ?string $modelLabel = 'Resep';

    protected static ?string $pluralModelLabel = 'Resep';

    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return RoleAccess::canViewPrescriptions();
    }

    public static function canViewAny(): bool
    {
        return RoleAccess::canViewPrescriptions();
    }

    public static function canCreate(): bool
    {
        return RoleAccess::canManagePrescriptions();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::canManagePrescriptions();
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
            return $query->where('doctor_id', $user->doctor->id);
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Resep')
                    ->schema([
                        Forms\Components\Select::make('visit_id')
                            ->label('Kunjungan')
                            ->relationship('visit', 'id')
                            ->searchable()
                            ->preload()
                            ->required(),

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
                                'issued' => 'Issued',
                            ])
                            ->default('draft')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Item Obat')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('medicine_id')
                                    ->label('Obat')
                                    ->relationship('medicine', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Forms\Components\TextInput::make('dosage')
                                    ->label('Dosis')
                                    ->placeholder('3x1')
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('quantity')
                                    ->label('Jumlah')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required(),

                                Forms\Components\Textarea::make('instruction')
                                    ->label('Aturan Pakai')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('visit.patient.name')
                    ->label('Pasien')
                    ->searchable(),

                Tables\Columns\TextColumn::make('doctor.user.name')
                    ->label('Dokter')
                    ->default('-'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'issued' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('Jumlah Item')
                    ->counts('items'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'issued' => 'Issued',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::canManagePrescriptions()),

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
            'index' => Pages\ListPrescriptions::route('/'),
            'create' => Pages\CreatePrescription::route('/create'),
            'edit' => Pages\EditPrescription::route('/{record}/edit'),
        ];
    }
}