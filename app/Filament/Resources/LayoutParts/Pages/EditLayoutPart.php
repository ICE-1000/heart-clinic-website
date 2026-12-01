<?php

namespace App\Filament\Resources\LayoutParts\Pages;

use App\Filament\Forms\BlockContentEditor;
use App\Filament\Resources\LayoutParts\LayoutPartResource;
use App\Support\Blocks\BlockEditor;
use Filament\Resources\Pages\EditRecord;

class EditLayoutPart extends EditRecord
{
    protected static string $resource = LayoutPartResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $blocks = $this->record->blocks ?? [];
        $data['content_rows'] = BlockContentEditor::toForm(BlockEditor::flatten($blocks));
        $data['blocks_json'] = json_encode($blocks, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $original = json_encode($this->record->blocks ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $json = $data['blocks_json'] ?? null;
        $data['blocks'] = ($json !== null && trim($json) !== trim($original))
            ? (json_decode($json, true) ?: [])
            : BlockEditor::apply($this->record->blocks ?? [], BlockContentEditor::fromForm($data['content_rows'] ?? []));
        unset($data['content_rows'], $data['blocks_json']);

        return $data;
    }
}
