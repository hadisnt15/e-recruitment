<?php

namespace App\Filament\Resources\RecruitmentSteps;

use App\Filament\Resources\RecruitmentSteps\Pages\ManageRecruitmentSteps;
use App\Models\RecruitmentStep;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RecruitmentStepResource extends Resource
{
    protected static ?string $model = RecruitmentStep::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Recruitment Step';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('step')
                    ->required()
                    ->maxLength(255),
                TextInput::make('order')
                    ->integer(),
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Recruitment Step')
            ->columns([
                TextColumn::make('step')
                    ->label('Recruitment Step')
                    ->searchable(),
                TextColumn::make('order')
                    ->label('Recruitment Step Order'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRecruitmentSteps::route('/'),
        ];
    }
}
