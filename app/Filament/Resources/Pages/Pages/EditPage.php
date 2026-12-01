<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Forms\BlockContentEditor;
use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use App\Support\Blocks\BlockEditor;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('View page')->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => $this->record->url())->openUrlInNewTab(),
            DeleteAction::make()->hidden(fn () => $this->record->is_home),
        ];
    }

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

        // If the structure JSON was edited, it wins; otherwise apply the content edits.
        $blocks = ($json !== null && trim($json) !== trim($original))
            ? (json_decode($json, true) ?: [])
            : BlockEditor::apply($this->record->blocks ?? [], BlockContentEditor::fromForm($data['content_rows'] ?? []));

        unset($data['content_rows'], $data['blocks_json']);
        if (($data['template'] ?? $this->record->template) === 'blocks') {
            $data['blocks'] = $blocks;
        }
        if (! empty($data['is_home'])) {
            Page::whereKeyNot($this->record->id)->where('is_home', true)->update(['is_home' => false]);
        }

        return $data;
    }
}
