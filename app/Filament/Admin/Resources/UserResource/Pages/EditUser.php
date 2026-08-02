<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }

    // Убрали "?" перед Model. Теперь типы совпадают на 100%.
    public function getRecord(): Model
    {
        return $this->resolveRecord($this->getRouteParameterValue('record'))->withTrashed()->first();
    }
}
