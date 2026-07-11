<?php

namespace App\Filament\Admin\Resources\VisitResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    protected static ?string $title = 'Lampiran';

    protected static ?string $modelLabel = 'Lampiran';

    protected static ?string $pluralModelLabel = 'Lampiran';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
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
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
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

                Tables\Columns\TextColumn::make('file_path')
                    ->label('File')
                    ->limit(40),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Lampiran'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ]);
    }
}