<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VisitResource\Pages;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\AttachmentsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\MedicalRecordsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\PrescriptionsRelationManager;
use App\Filament\Admin\Resources\VisitResource\RelationManagers\VitalSignsRelationManager;
use App\Models\Doctor;
use App\Models\Visit;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VisitResource extends Resource
{
    protected static ?string $model = Visit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Pelayanan';

    protected static ?string $navigationLabel = 'Kunjungan';

    protected static ?string $modelLabel = 'Kunjungan';

    protected static ?string $pluralModelLabel = 'Kunjungan';

    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return RoleAccess::canViewVisits();
    }

    public static function canViewAny(): bool
    {
        return RoleAccess::canViewVisits();
    }

    public static function canCreate(): bool
    {
        return RoleAccess::canManageVisits();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::canManageVisits();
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
        $query = parent::getEloquentQuery()
            ->with([
                'appointment',
                'patient',
                'doctor.user',
                'department',
            ]);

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
                Forms\Components\Section::make('Data Kunjungan')
                    ->schema([
                        Forms\Components\Select::make('appointment_id')
                            ->label('Appointment')
                            ->relationship('appointment', 'id')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Forms\Components\Select::make('patient_id')
                            ->label('Pasien')
                            ->relationship('patient', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('department_id')
                            ->label('Poli')
                            ->relationship('department', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('doctor_id')
                            ->label('Dokter')
                            ->relationship('doctor', 'specialization')
                            ->getOptionLabelFromRecordUsing(fn (Doctor $record): string => ($record->user?->name ?? 'Tanpa User') . ' - ' . $record->specialization)
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Forms\Components\DateTimePicker::make('visit_date')
                            ->label('Tanggal Kunjungan')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->seconds(false)
                            ->default(now())
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'waiting' => 'Waiting',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('waiting')
                            ->required(),

                        Forms\Components\Textarea::make('complaint')
                            ->label('Keluhan')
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
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('Pasien')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Poli')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('doctor.user.name')
                    ->label('Dokter')
                    ->searchable()
                    ->default('-'),

                Tables\Columns\TextColumn::make('visit_date')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'waiting' => 'warning',
                        'in_progress' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('complaint')
                    ->label('Keluhan')
                    ->limit(45)
                    ->default('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('visit_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'waiting' => 'Waiting',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),

                Tables\Filters\SelectFilter::make('department_id')
                    ->label('Poli')
                    ->relationship('department', 'name'),

                Tables\Filters\SelectFilter::make('doctor_id')
                    ->label('Dokter')
                    ->relationship('doctor.user', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('print')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (Visit $record): string => VisitResource::getUrl('print', ['record' => $record]))
                    ->openUrlInNewTab(),

                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::canManageVisits()),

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
        return [
            VitalSignsRelationManager::class,
            MedicalRecordsRelationManager::class,
            PrescriptionsRelationManager::class,
            AttachmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVisits::route('/'),
            'create' => Pages\CreateVisit::route('/create'),
            'view' => Pages\ViewVisit::route('/{record}'),
            'edit' => Pages\EditVisit::route('/{record}/edit'),
            'print' => Pages\PrintVisit::route('/{record}/print'),
        ];
    }
}