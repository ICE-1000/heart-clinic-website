<?php

namespace App\Filament\Resources\Events;

use App\Models\Event;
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
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Group::make()->columnSpan(2)->schema([
                Section::make()->schema([
                    TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set, ?string $state, string $operation) => $operation === 'create' && blank($get('slug')) ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->label('Web address')->prefix(url('events').'/')->required()->alphaDash()->unique(ignoreRecord: true),
                    Textarea::make('excerpt')->label('Short summary')->rows(2),
                    RichEditor::make('description')->fileAttachmentsDisk('public')->fileAttachmentsDirectory('uploads/'.date('Y/m')),
                ]),
            ]),
            Group::make()->schema([
                Section::make('When')->schema([
                    Toggle::make('all_day')->label('All-day event')->live(),
                    DateTimePicker::make('starts_at')->label('Starts')->required()->seconds(false)->native(false)
                        ->time(fn (Get $get) => ! $get('all_day')),
                    DateTimePicker::make('ends_at')->label('Ends')->seconds(false)->native(false)->afterOrEqual('starts_at')
                        ->time(fn (Get $get) => ! $get('all_day')),
                ]),
                Section::make('Where & who')->schema([
                    Select::make('venue_id')->label('Venue')->relationship('venue', 'name')->searchable()->preload()
                        ->createOptionForm([TextInput::make('name')->required(), TextInput::make('address'), TextInput::make('city'), TextInput::make('country')->default('Zambia')]),
                    Select::make('organizer_id')->label('Organizer')->relationship('organizer', 'name')->searchable()->preload()
                        ->createOptionForm([TextInput::make('name')->required(), TextInput::make('phone'), TextInput::make('email')->email()]),
                    TextInput::make('cost')->placeholder('Free'),
                    TextInput::make('website')->url(),
                ]),
                Section::make('Publishing')->schema([
                    Select::make('status')->options(['published' => 'Published', 'draft' => 'Draft'])->default('published')->required(),
                    FileUpload::make('featured_image')->label('Image')->image()->disk('public')->directory('uploads/'.date('Y/m')),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('starts_at', 'desc')->columns([
            ImageColumn::make('featured_image')->label('')->disk('public')->square(),
            TextColumn::make('title')->searchable()->wrap()->limit(70),
            TextColumn::make('starts_at')->label('Date')->dateTime('j M Y, H:i')->sortable(),
            TextColumn::make('venue.name')->label('Venue')->toggleable(),
            TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
        ])->filters([
            TernaryFilter::make('upcoming')->label('When')->trueLabel('Upcoming')->falseLabel('Past')
                ->queries(true: fn (Builder $query) => $query->where('starts_at', '>=', now()->startOfDay()), false: fn (Builder $query) => $query->where('starts_at', '<', now()->startOfDay())),
        ])->recordActions([
            Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Event $r) => $r->url())->openUrlInNewTab(),
            EditAction::make(),
        ])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
