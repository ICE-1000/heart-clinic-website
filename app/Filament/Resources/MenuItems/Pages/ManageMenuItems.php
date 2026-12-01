<?php

namespace App\Filament\Resources\MenuItems\Pages;

use App\Filament\Resources\MenuItems\MenuItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMenuItems extends ManageRecords
{
    protected static string $resource = MenuItemResource::class;

    protected ?string $subheading = 'Drag rows to change the order. Links shown under another link appear in its drop-down.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Add link')];
    }
}
