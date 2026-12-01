<?php

namespace App\Filament\Resources\MenuItems;

use App\Models\Menu;
use App\Models\MenuItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Main menu';

    protected static ?string $modelLabel = 'menu link';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('menu_id')->label('Menu')->options(fn () => Menu::pluck('name', 'id'))->default(fn () => Menu::value('id'))->required(),
            Select::make('parent_id')->label('Show under')->placeholder('Top level')
                ->options(fn (Get $get, ?MenuItem $record) => MenuItem::query()->with('page', 'parent.page')
                    ->where('menu_id', $get('menu_id'))
                    ->when($record, fn ($query) => $query->whereKeyNot($record->id))
                    ->orderBy('sort_order')->get()
                    ->mapWithKeys(fn (MenuItem $i) => [$i->id => ($i->parent ? $i->parent->label().' › ' : '').$i->label()])),
            Select::make('page_id')->label('Link to page')->relationship('page', 'title')->searchable()->preload()->live()
                ->placeholder('— or enter a web address below —'),
            TextInput::make('url')->label('Web address')->placeholder('# for a heading with sub-items, /events, https://…')
                ->hidden(fn (Get $get) => filled($get('page_id'))),
            TextInput::make('title')->label('Text shown in menu')->placeholder('Defaults to the page title'),
            TextInput::make('sort_order')->label('Order')->numeric()->default(fn () => (MenuItem::max('sort_order') ?? 0) + 1),
            Toggle::make('new_tab')->label('Open in a new tab'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['page', 'parent.page', 'parent.parent.page']))
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->columns([
                TextColumn::make('menu_text')->label('Menu text')
                    ->state(fn (MenuItem $r) => str_repeat('— ', ($r->parent ? 1 : 0) + ($r->parent?->parent ? 1 : 0)).$r->label()),
                TextColumn::make('under_label')->label('Under')->state(fn (MenuItem $r) => $r->parent?->label()),
                TextColumn::make('goes_to')->label('Goes to')->state(fn (MenuItem $r) => $r->page ? '/'.$r->page->slug : $r->url)->color('gray'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageMenuItems::route('/')];
    }
}
