<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Visit;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Pelayanan';

    protected static ?string $navigationLabel = 'Appointment';

    protected static ?string $modelLabel = 'Appointment';

    protected static ?string $pluralModelLabel = 'Appointment';

    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return RoleAccess::canViewAppointments();
    }

    public static function canViewAny(): bool
    {
        return RoleAccess::canViewAppointments();
    }

    public static function canCreate(): bool
    {
        return RoleAccess::canManageAppointments();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::canManageAppointments();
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
                Forms\Components\Section::make('Data Appointment')
                    ->schema([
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
                            ->preload(),

                        Forms\Components\DateTimePicker::make('schedule_at')
                            ->label('Jadwal')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'cancelled' => 'Cancelled',
                                'completed' => 'Completed',
                                'no_show' => 'No Show',
                            ])
                            ->default('pending')
                            ->required(),

                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan')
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
                Tables\Columns\TextColumn::make('patient.mr_number')
                    ->label('No. RM')
                    ->searchable()
                    ->sortable(),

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
                    ->default('-')
                    ->searchable(),

                Tables\Columns\TextColumn::make('schedule_at')
                    ->label('Jadwal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        'completed' => 'primary',
                        'no_show' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('visit_exists')
                    ->label('Visit')
                    ->state(fn (Appointment $record): bool => $record->visit()->exists())
                    ->boolean(),
            ])
            ->defaultSort('schedule_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                        'completed' => 'Completed',
                        'no_show' => 'No Show',
                    ]),

                Tables\Filters\SelectFilter::make('department_id')
                    ->label('Poli')
                    ->relationship('department', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === 'pending' && RoleAccess::canManageAppointments())
                    ->requiresConfirmation()
                    ->action(function (Appointment $record): void {
                        $record->update([
                            'status' => 'confirmed',
                        ]);

                        Notification::make()
                            ->title('Appointment berhasil dikonfirmasi')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('create_visit')
                    ->label('Buat Kunjungan')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('primary')
                    ->visible(fn (Appointment $record): bool => $record->status === 'confirmed' && ! $record->visit()->exists() && RoleAccess::canManageVisits())
                    ->form([
                        Forms\Components\DateTimePicker::make('visit_date')
                            ->label('Tanggal Kunjungan')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->default(now())
                            ->required(),

                        Forms\Components\Textarea::make('complaint')
                            ->label('Keluhan Awal')
                            ->rows(3)
                            ->placeholder('Contoh: Demam dan pusing sejak 2 hari lalu.')
                            ->required(),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        Visit::query()->create([
                            'appointment_id' => $record->id,
                            'patient_id' => $record->patient_id,
                            'doctor_id' => $record->doctor_id,
                            'department_id' => $record->department_id,
                            'visit_date' => $data['visit_date'],
                            'status' => 'waiting',
                            'complaint' => $data['complaint'],
                        ]);

                        Notification::make()
                            ->title('Kunjungan berhasil dibuat')
                            ->body('Data appointment berhasil diproses menjadi kunjungan pasien.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Appointment $record): bool => in_array($record->status, ['pending', 'confirmed'], true) && RoleAccess::canManageAppointments())
                    ->requiresConfirmation()
                    ->action(function (Appointment $record): void {
                        $record->update([
                            'status' => 'cancelled',
                        ]);

                        Notification::make()
                            ->title('Appointment berhasil dibatalkan')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::canManageAppointments()),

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
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'view' => Pages\ViewAppointment::route('/{record}'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}