<?php

namespace App\Filament\Resources\Categories;

use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('slug')->required()->alphaDash()->helperText('Used by document lists on pages (e.g. "research").'),
            Select::make('type')->options(['post' => 'News', 'download' => 'Documents'])->required()->default('download'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('slug')->color('gray'),
            TextColumn::make('type')->badge()->formatStateUsing(fn ($state) => $state === 'post' ? 'News' : 'Documents'),
            TextColumn::make('downloads_count')->counts('downloads')->label('Documents'),
            TextColumn::make('posts_count')->counts('posts')->label('Stories'),
        ])->filters([SelectFilter::make('type')->options(['post' => 'News', 'download' => 'Documents'])])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCategories::route('/')];
    }
}
