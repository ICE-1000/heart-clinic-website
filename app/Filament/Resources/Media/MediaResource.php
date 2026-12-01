<?php

namespace App\Filament\Resources\Media;

use App\Models\Media;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Number;
use UnitEnum;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Media library';

    protected static ?string $pluralModelLabel = 'media';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('path')->label('File')->required()->disk('public')->directory('uploads/'.date('Y/m'))
                ->preserveFilenames()->imageEditor()->maxSize(20480)->columnSpanFull(),
            TextInput::make('title'),
            TextInput::make('alt')->label('Alternative text')->helperText('Describe the image for people using screen readers.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            ImageColumn::make('path')->label('')->disk('public')->square()->size(56)
                ->visible(true),
            TextColumn::make('title')->searchable()->description(fn (Media $r) => $r->path)->wrap(),
            TextColumn::make('mime_type')->label('Type')->toggleable(),
            TextColumn::make('size')->formatStateUsing(fn ($state) => $state ? Number::fileSize($state) : '')->sortable(),
            TextColumn::make('created_at')->label('Added')->date()->sortable(),
        ])->recordActions([
            Action::make('copy')->label('Link')->icon('heroicon-o-link')->url(fn (Media $r) => $r->url())->openUrlInNewTab(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageMedia::route('/')];
    }
}
