<?php

namespace App\Filament\Resources\JobVacancies;

use App\Filament\Resources\JobVacancies\Pages\ManageJobVacancies;
use App\Models\JobVacancy;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JobVacancyResource extends Resource
{
    protected static ?string $model = JobVacancy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Job Vacancy';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('job_title')
                    ->label('Job Title')
                    ->required()
                    ->maxLength(255),
                RichEditor::make('job_description')
                    ->label('Job Description')
                    ->required(),
                DatePicker::make('valid_from')  
                    ->label('Valid From')
                    ->required(),
                DatePicker::make('valid_to')
                    ->label('Valid To'),
                Radio::make('status')
                    ->label('Status')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'closed'
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Job Vacancy')
            ->columns([
                TextColumn::make('job_title')
                    ->searchable()
                    // ->description(fn (JobVacancy $record): string => $record->job_description)
                    ,
                TextColumn::make('job_description')
                    ->formatStateUsing(fn ($state) => nl2br(e($state)))
                    ->html()
                    ->limitList(1)
                    ->expandableLimitedList(),
                TextColumn::make('valid_period')
                    ->label('Valid Period')
                    ->getStateUsing(fn ($record) => 
                        Carbon::parse($record->valid_from)->format('d M Y') . 
                        ' - ' . 
                        Carbon::parse($record->valid_to)->format('d M Y')
                    ),
                TextColumn::make('status')
                    ->label('Status')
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
            'index' => ManageJobVacancies::route('/'),
        ];
    }
}
