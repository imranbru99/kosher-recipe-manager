<?php

namespace App\Filament\Desk;

use App\Filament\Desk\KosherRecipeResource\Pages;
use App\Models\KosherRecipe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KosherRecipeResource extends Resource
{
    protected static ?string $model = KosherRecipe::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Recipes';

    protected static ?string $modelLabel = 'Kosher Recipe Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('recipe_name')->label('Recipe')->required()->maxLength(180),
                Forms\Components\Select::make('category')->label('Category')->options(['meat' => 'Meat', 'dairy' => 'Dairy', 'pareve' => 'Pareve'])->required(),
                Forms\Components\TextInput::make('serves')->label('Serves')->numeric(),
                Forms\Components\Toggle::make('passover')->label('Passover version'),
                Forms\Components\TextInput::make('hechsher_note')->label('Hechsher note')->required()->maxLength(180),
                Forms\Components\DatePicker::make('last_made')->label('Last made'),
                Forms\Components\Textarea::make('method')->label('Method')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recipe_name')->label('Recipe')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->label('Category')->badge()->searchable(),
                Tables\Columns\TextColumn::make('serves')->label('Serves')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('passover')->label('Passover version')->boolean(),
                Tables\Columns\TextColumn::make('hechsher_note')->label('Hechsher note')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_made')->label('Last made')->date()->sortable(),
                Tables\Columns\TextColumn::make('method')->label('Method')->limit(40)->toggleable(),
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
