<?php

namespace App\Filament\Admin\Resources\PatientResource\RelationManagers;

use App\Models\Doctor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VisitsRelationManager extends RelationManager
{
    protected static string $relationship = 'visits';

    protected static ?string $title = 'Riwayat Kunjungan';

    protected static ?string $modelLabel = 'Kunjungan';

    protected static ?string $pluralModelLabel = 'Riwayat Kunjungan';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('appointment_id')
                    ->label('Appointment')
                    ->relationship('appointment', 'id')
                    ->searchable()
                    ->preload(),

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

                Forms\Components\DateTimePicker::make('visit_date')
                    ->label('Tanggal Kunjungan')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i')
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'waiting' => 'Waiting',
                        'in_progress' => 'In Progress',
                        'lab_waiting' => 'Lab Waiting',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('waiting')
                    ->required(),

                Forms\Components\Textarea::make('complaint')
                    ->label('Keluhan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('visit_date')
            ->columns([
                Tables\Columns\TextColumn::make('visit_date')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Poli')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('doctor.user.name')
                    ->label('Dokter')
                    ->default('-'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'waiting' => 'warning',
                        'in_progress' => 'info',
                        'lab_waiting' => 'gray',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('complaint')
                    ->label('Keluhan')
                    ->limit(50),
            ])
            ->defaultSort('visit_date', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Kunjungan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ]);
    }
}