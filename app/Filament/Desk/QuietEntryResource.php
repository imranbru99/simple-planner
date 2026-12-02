<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuietEntryResource\Pages;
use App\Models\QuietEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuietEntryResource extends Resource
{
    protected static ?string $model = QuietEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';

    protected static ?string $navigationLabel = 'Plan';

    protected static ?string $modelLabel = 'Simple Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('matters')->label('What matters')->required()->maxLength(180),
                Forms\Components\TextInput::make('can_wait')->label('Can wait')->required()->maxLength(180),
                Forms\Components\Textarea::make('reason')->label('Reason')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('matters')->label('What matters')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('can_wait')->label('Can wait')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Reason')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
