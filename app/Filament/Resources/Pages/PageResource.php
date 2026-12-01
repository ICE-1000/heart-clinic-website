<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Forms\BlockContentEditor;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make()->persistTabInQueryString()->columnSpanFull()->tabs([
                Tab::make('Page')->icon('heroicon-o-pencil-square')->schema([
                    Section::make()->columns(2)->schema([
                        TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                                if ($operation === 'create' && blank($get('slug'))) {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')->label('Web address')->prefix(url('/').'/')->required()
                            ->alphaDash()->unique(ignoreRecord: true)->disabled(fn (?Page $record) => $record?->is_home)->dehydrated(),
                        Select::make('status')->options(['published' => 'Published', 'draft' => 'Draft'])->default('published')->required(),
                        Select::make('template')->label('Layout')->options([
                            'content' => 'Simple page (title band + text)',
                            'blocks' => 'Designed page (imported layout)',
                            'events' => 'Events calendar',
                        ])->default('content')->required()->live(),
                        Select::make('parent_id')->label('Parent page')->relationship('parent', 'title', fn ($query, ?Page $record) => $record ? $query->whereKeyNot($record->id) : $query)
                            ->searchable()->preload()->placeholder('None'),
                        Toggle::make('is_home')->label('Use as home page')->inline(false)
                            ->helperText('Only one page can be the home page.'),
                    ]),
                    RichEditor::make('body')->label('Page text')->visible(fn (Get $get) => $get('template') === 'content')
                        ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('uploads/editor')->columnSpanFull(),
                    BlockContentEditor::make()->visible(fn (Get $get) => $get('template') === 'blocks')->columnSpanFull(),
                ]),
                Tab::make('Search & sharing')->icon('heroicon-o-magnifying-glass')->schema([
                    TextInput::make('meta_title')->label('Title shown in search results')->maxLength(70)->placeholder('Defaults to the page title'),
                    Textarea::make('meta_description')->label('Description shown in search results')->rows(3)->maxLength(170),
                ]),
                Tab::make('Advanced')->icon('heroicon-o-code-bracket')->visible(fn (Get $get) => $get('template') === 'blocks')->schema([
                    Textarea::make('blocks_json')->label('Layout structure (JSON)')->rows(18)
                        ->helperText('The full block tree for this page. Changing it can break the layout – keep a copy before editing.')
                        ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px'])
                        ->rule('json'),
                    Textarea::make('css')->label('Page styles (CSS)')->rows(18)
                        ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px']),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('title')
            ->columns([
                TextColumn::make('title')->searchable()->sortable()
                    ->description(fn (Page $r) => $r->is_home ? '/ (home page)' : '/'.$r->slug),
                TextColumn::make('template')->label('Layout')->badge()
                    ->formatStateUsing(fn (string $state) => ['blocks' => 'Designed', 'content' => 'Simple', 'events' => 'Events'][$state] ?? $state),
                TextColumn::make('parent.title')->label('Parent')->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_home')->label('Home')->boolean()->trueIcon('heroicon-s-home')->falseIcon(''),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                TextColumn::make('updated_at')->label('Last changed')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['published' => 'Published', 'draft' => 'Draft']),
                SelectFilter::make('template')->label('Layout')->options(['blocks' => 'Designed', 'content' => 'Simple', 'events' => 'Events']),
            ])
            ->recordActions([
                Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Page $r) => $r->url())->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
