<?php

namespace App\Filament\Resources\LayoutParts;

use App\Filament\Forms\BlockContentEditor;
use App\Models\LayoutPart;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class LayoutPartResource extends Resource
{
    protected static ?string $model = LayoutPart::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-group';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Header & footer';

    protected static ?string $modelLabel = 'site section';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make()->columnSpanFull()->tabs([
                Tab::make('Content')->schema([
                    Toggle::make('active')->label('Show on every page'),
                    BlockContentEditor::make()->label('Content'),
                ]),
                Tab::make('Advanced')->schema([
                    Textarea::make('blocks_json')->label('Layout structure (JSON)')->rows(18)->rule('json')
                        ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px']),
                    Textarea::make('css')->label('Styles (CSS)')->rows(18)
                        ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px']),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name'),
            IconColumn::make('active')->boolean(),
            TextColumn::make('updated_at')->label('Last changed')->since(),
        ])->recordActions([EditAction::make()])->paginated(false);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLayoutParts::route('/'),
            'edit' => Pages\EditLayoutPart::route('/{record}/edit'),
        ];
    }
}
