<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PatientResource\Pages;
use App\Filament\Admin\Resources\PatientResource\RelationManagers\AppointmentsRelationManager;
use App\Filament\Admin\Resources\PatientResource\RelationManagers\VisitsRelationManager;
use App\Models\Patient;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Pasien';

    protected static ?string $modelLabel = 'Pasien';

    protected static ?string $pluralModelLabel = 'Pasien';

    protected static ?int $navigationSort = 1;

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
        return RoleAccess::canManagePatients();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::canManagePatients();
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
            ->withCount([
                'appointments',
                'visits',
            ]);

        $user = RoleAccess::user();

        if ($user?->hasRole('doctor') && $user->doctor) {
            return $query->whereHas('visits', function (Builder $visitQuery) use ($user): void {
                $visitQuery->where('doctor_id', $user->doctor->id);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Pasien')
                    ->schema([
                        Forms\Components\TextInput::make('mr_number')
                            ->label('Nomor Rekam Medis')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->default(fn (): string => 'RM-' . date('Y') . '-' . str_pad((Patient::query()->max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT))
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nik')
                            ->label('NIK')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Pasien')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\DatePicker::make('dob')
                            ->label('Tanggal Lahir')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->required(),

                        Forms\Components\Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options([
                                'male' => 'Laki-laki',
                                'female' => 'Perempuan',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('phone')
                            ->label('No. HP')
                            ->tel()
                            ->maxLength(30),

                        Forms\Components\Textarea::make('address')
                            ->label('Alamat')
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
                Tables\Columns\TextColumn::make('mr_number')
                    ->label('No. RM')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('gender')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'male' => 'Laki-laki',
                        'female' => 'Perempuan',
                        default => '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('dob')
                    ->label('Tanggal Lahir')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('appointments_count')
                    ->label('Appointment')
                    ->sortable(),

                Tables\Columns\TextColumn::make('visits_count')
                    ->label('Kunjungan')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'male' => 'Laki-laki',
                        'female' => 'Perempuan',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::canManagePatients()),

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
            AppointmentsRelationManager::class,
            VisitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'view' => Pages\ViewPatient::route('/{record}'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}