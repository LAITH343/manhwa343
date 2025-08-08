<?php

namespace App\Filament\Resources\ManhwaResource\Pages;

use App\Filament\Resources\ManhwaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManhwas extends ListRecords
{
    protected static string $resource = ManhwaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
