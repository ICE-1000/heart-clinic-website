<?php

namespace App\Filament\Resources\Posts;

use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'News & stories';

    protected static ?string $modelLabel = 'story';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Group::make()->columnSpan(2)->schema([
                Section::make()->schema([
                    TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set, ?string $state, string $operation) => $operation === 'create' && blank($get('slug')) ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->label('Web address')->prefix(url('news').'/')->required()->alphaDash()->unique(ignoreRecord: true),
                    Textarea::make('excerpt')->label('Short summary')->rows(2)->helperText('Shown on the news list. Leave empty to use the start of the story.'),
                    RichEditor::make('body')->label('Story')->required()
                        ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('uploads/'.date('Y/m')),
                ]),
            ]),
            Group::make()->schema([
                Section::make('Publishing')->schema([
                    Select::make('status')->options(['published' => 'Published', 'draft' => 'Draft'])->default('published')->required(),
                    DateTimePicker::make('published_at')->label('Publish date')->default(now()),
                    Select::make('author_id')->label('Author')->relationship('author', 'name')->default(fn () => auth()->id()),
                    Select::make('categories')->relationship('categories', 'name', fn ($query) => $query->where('type', 'post'))->multiple()->preload()
                        ->createOptionForm([TextInput::make('name')->required()])
                        ->createOptionUsing(fn (array $data) => \App\Models\Category::create(['name' => $data['name'], 'slug' => Str::slug($data['name']), 'type' => 'post'])->id),
                ]),
                Section::make('Image')->schema([
                    FileUpload::make('featured_image')->hiddenLabel()->image()->imageEditor()->disk('public')->directory('uploads/'.date('Y/m')),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('published_at', 'desc')->columns([
            ImageColumn::make('featured_image')->label('')->disk('public')->square(),
            TextColumn::make('title')->searchable()->wrap()->limit(70),
            TextColumn::make('author.name')->label('Author')->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
            TextColumn::make('published_at')->label('Published')->date()->sortable(),
            TextColumn::make('views')->numeric()->sortable()->toggleable(),
        ])->recordActions([
            Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Post $r) => $r->url())->openUrlInNewTab(),
            EditAction::make(),
        ])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
