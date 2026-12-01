<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['content_rows'], $data['blocks_json']);
        $data['blocks'] = [];
        if (! empty($data['is_home'])) {
            Page::where('is_home', true)->update(['is_home' => false]);
        }

        return $data;
    }
}
