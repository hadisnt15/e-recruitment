<?php

namespace App\Filament\Resources\Psychotests\Pages;

use App\Filament\Resources\Psychotests\PsychotestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePsychotests extends ManageRecords
{
    protected static string $resource = PsychotestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
