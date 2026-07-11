<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AuditLogObserver
{
    public function created(Model $model): void
    {
        $this->writeLog(
            model: $model,
            action: 'create',
            oldValues: null,
            newValues: $this->cleanValues($model->getAttributes())
        );
    }

    public function updated(Model $model): void
    {
        $changes = Arr::except($model->getChanges(), [
            'updated_at',
        ]);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];
        $newValues = [];

        foreach ($changes as $key => $value) {
            $oldValues[$key] = $model->getOriginal($key);
            $newValues[$key] = $value;
        }

        $this->writeLog(
            model: $model,
            action: 'update',
            oldValues: $this->cleanValues($oldValues),
            newValues: $this->cleanValues($newValues)
        );
    }

    public function deleted(Model $model): void
    {
        $this->writeLog(
            model: $model,
            action: 'delete',
            oldValues: $this->cleanValues($model->getOriginal()),
            newValues: null
        );
    }

    private function writeLog(Model $model, string $action, ?array $oldValues, ?array $newValues): void
    {
        if ($model instanceof AuditLog) {
            return;
        }

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'table_name' => $model->getTable(),
            'record_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }

    private function cleanValues(array $values): array
    {
        return Arr::except($values, [
            'password',
            'remember_token',
            'email_verified_at',
        ]);
    }
}