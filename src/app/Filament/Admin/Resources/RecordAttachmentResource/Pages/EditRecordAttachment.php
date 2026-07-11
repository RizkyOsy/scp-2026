<?php

namespace App\Filament\Admin\Resources\RecordAttachmentResource\Pages;

use App\Filament\Admin\Resources\RecordAttachmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecordAttachment extends EditRecord
{
    protected static string $resource = RecordAttachmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
