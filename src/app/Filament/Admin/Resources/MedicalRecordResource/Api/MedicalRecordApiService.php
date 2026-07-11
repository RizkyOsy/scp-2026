<?php
namespace App\Filament\Admin\Resources\MedicalRecordResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Admin\Resources\MedicalRecordResource;
use Illuminate\Routing\Router;


class MedicalRecordApiService extends ApiService
{
    protected static string | null $resource = MedicalRecordResource::class;

    public static function handlers() : array
    {
        return [
            Handlers\CreateHandler::class,
            Handlers\UpdateHandler::class,
            Handlers\DeleteHandler::class,
            Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class
        ];

    }
}
