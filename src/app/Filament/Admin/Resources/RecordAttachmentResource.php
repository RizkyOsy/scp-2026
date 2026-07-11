<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RecordAttachmentResource\Pages;
use App\Models\RecordAttachment;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RecordAttachmentResource extends Resource
{
    protected static ?string $model = RecordAttachment::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-clip';

    protected static ?string $navigationGroup = 'Pemeriksaan';

    protected static ?string $navigationLabel = 'Lampiran';

    protected static ?string $modelLabel = 'Lampiran';

    protected static ?string $pluralModelLabel = 'Lampiran';

    protected static ?int $navigationSort = 5;

    public static function shouldRegisterNavigation(): bool
    {
        return RoleAccess::canViewMedicalRecords();
    }

    public static function canViewAny(): bool
    {
        return RoleAccess::canViewMedicalRecords();
    }

    public static function canCreate(): bool
    {
        return RoleAccess::clinicalStaff();
    }

    public static function canEdit($record): bool
    {
        return RoleAccess::clinicalStaff();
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
                Forms\Components\Section::make('Lampiran Rekam Medis')
                    ->schema([
                        Forms\Components\Select::make('visit_id')
                            ->label('Kunjungan')
                            ->relationship('visit', 'id')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('uploaded_by')
                            ->label('Diunggah Oleh')
                            ->relationship('uploadedBy', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn (): ?int => auth()->id()),

                        Forms\Components\FileUpload::make('file_path')
                            ->label('File')
                            ->directory('record-attachments')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'image/jpeg',
                                'image/png',
                            ])
                            ->maxSize(2048)
                            ->required(),

                        Forms\Components\TextInput::make('file_type')
                            ->label('Jenis File')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('description')
                            ->label('Deskripsi')
                            ->maxLength(255)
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

                Tables\Columns\TextColumn::make('uploadedBy.name')
                    ->label('Uploader')
                    ->default('-'),

                Tables\Columns\TextColumn::make('file_type')
                    ->label('Jenis')
                    ->default('-'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(40)
                    ->default('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => RoleAccess::clinicalStaff()),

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
            'index' => Pages\ListRecordAttachments::route('/'),
            'create' => Pages\CreateRecordAttachment::route('/create'),
            'edit' => Pages\EditRecordAttachment::route('/{record}/edit'),
        ];
    }
}