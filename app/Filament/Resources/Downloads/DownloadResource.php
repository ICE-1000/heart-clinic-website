<?php

namespace App\Filament\Resources\Downloads;

use App\Models\Category;
use App\Models\Download;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use UnitEnum;

class DownloadResource extends Resource
{
    protected static ?string $model = Download::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Documents';

    protected static ?string $modelLabel = 'document';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Group::make()->columnSpan(2)->schema([
                Section::make()->schema([
                    TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set, ?string $state, string $operation) => $operation === 'create' && blank($get('slug')) ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->label('Web address')->prefix(url('downloads').'/')->required()->alphaDash()->unique(ignoreRecord: true),
                    RichEditor::make('description')->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo']),
                    FileUpload::make('file_path')->label('File')->required()->disk('public')->directory('downloads')
                        ->preserveFilenames()->maxSize(51200)->downloadable()->openable()
                        ->storeFileNamesIn('file_name')
                        ->afterStateUpdated(function ($state, Set $set) {
                            if ($state instanceof TemporaryUploadedFile) {
                                $set('file_size', $state->getSize());
                            }
                        }),
                ]),
            ]),
            Group::make()->schema([
                Section::make()->schema([
                    Select::make('status')->options(['published' => 'Published', 'draft' => 'Draft'])->default('published')->required(),
                    Select::make('categories')->label('Sections')->helperText('Which document lists this appears in (Research, Publications…).')
                        ->relationship('categories', 'name', fn ($query) => $query->where('type', 'download'))->multiple()->preload()
                        ->createOptionForm([TextInput::make('name')->required()])
                        ->createOptionUsing(fn (array $data) => Category::create(['name' => $data['name'], 'slug' => Str::slug($data['name']), 'type' => 'download'])->id),
                    Select::make('display')->label('Show as')->options(['download' => 'Download link', 'flipbook' => '3D flipbook (page-turning)'])->default('download'),
                    TextInput::make('download_count')->label('Downloads so far')->numeric()->default(0),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('title')->searchable()->wrap()->limit(70),
            TextColumn::make('categories.name')->label('Sections')->badge(),
            TextColumn::make('file_size')->label('Size')->formatStateUsing(fn (Download $r) => $r->sizeLabel()),
            TextColumn::make('download_count')->label('Downloads')->numeric()->sortable(),
            TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
        ])->filters([
            SelectFilter::make('category')->label('Section')
                ->options(fn () => Category::where('type', 'download')->pluck('name', 'id'))
                ->query(fn (Builder $query, array $data) => $data['value'] ? $query->whereHas('categories', fn ($c) => $c->whereKey($data['value'])) : $query),
        ])->recordActions([
            Action::make('file')->label('Open')->icon('heroicon-o-arrow-down-tray')->url(fn (Download $r) => $r->fileUrl())->openUrlInNewTab()
                ->visible(fn (Download $r) => (bool) $r->file_path),
            EditAction::make(),
        ])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDownloads::route('/'),
            'create' => Pages\CreateDownload::route('/create'),
            'edit' => Pages\EditDownload::route('/{record}/edit'),
        ];
    }

    /** Keep file_size in step with the stored file. */
    public static function fillFileSize(array $data): array
    {
        if (! empty($data['file_path']) && Storage::disk('public')->exists($data['file_path'])) {
            $data['file_size'] = Storage::disk('public')->size($data['file_path']);
        }

        return $data;
    }
}
