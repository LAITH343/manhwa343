<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ManhwaResource\Pages;
use App\Filament\Resources\ManhwaResource\RelationManagers;
use App\Models\Manhwa;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManhwaResource extends Resource
{
    protected static ?string $model = Manhwa::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('id')->required(),
                TextInput::make('title')->required(),
                TextInput::make('description')->nullable(),
                TextInput::make('status')->nullable(),
                TextInput::make('author')->nullable(),
                TextInput::make('artist')->nullable(),
                TextInput::make('genres')->nullable(),
                TextInput::make('rating')->nullable()->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('description'),
                TextColumn::make('status'),
                TextColumn::make('author'),
                TextColumn::make('artist'),
                TextColumn::make('genres'),
                TextColumn::make('rating'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManhwas::route('/'),
            'create' => Pages\CreateManhwa::route('/create'),
            'edit' => Pages\EditManhwa::route('/{record}/edit'),
        ];
    }
}
