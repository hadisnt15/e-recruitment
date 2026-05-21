<?php

namespace App\Filament\Resources\RecruitmentSteps\Pages;

use App\Filament\Resources\RecruitmentSteps\RecruitmentStepResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageRecruitmentSteps extends ManageRecords
{
    protected static string $resource = RecruitmentStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
