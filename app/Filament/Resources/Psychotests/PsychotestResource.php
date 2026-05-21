<?php

namespace App\Filament\Resources\Psychotests;

use App\Filament\Resources\Psychotests\Pages\ManagePsychotests;
use App\Models\Psychotest;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PsychotestResource extends Resource
{
    protected static ?string $model = Psychotest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Psychotest';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question')
                    ->label('Psychotest Question')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(4),
                TextInput::make('point')
                    ->label('Point')
                    ->numeric()
                    ->required()
                    ->columnSpan(1),
                Select::make('answer')
                    ->label('Answer')
                    ->options([
                        'a' => 'a',
                        'b' => 'b',
                        'c' => 'c',
                        'd' => 'd',
                        'e' => 'e'
                    ])
                    ->required()
                    ->columnSpan(1),
                Repeater::make('choices')
    ->relationship()
    ->schema([

        TextInput::make('choice')
            ->label('Choice')
            ->readOnly()
            ->required()
            ->columnSpan(1),

        TextInput::make('description')
            ->label('Choice Description')
            ->required()
            ->columnSpan(3),

    ])
    ->columns(4)
    ->columnSpanFull()
    ->minItems(5)
    ->maxItems(5)
    ->addable(false)
    ->deletable(false)
    ->reorderable(false)
    ->default([
        ['choice' => 'a'],
        ['choice' => 'b'],
        ['choice' => 'c'],
        ['choice' => 'd'],
        ['choice' => 'e'],
    ])
            ])
            ->columns(6);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Psychotest')
            ->columns([
                TextColumn::make('question')
                    ->label('Psychotest')
                    ->searchable(),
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
            'index' => ManagePsychotests::route('/'),
        ];
    }
}
