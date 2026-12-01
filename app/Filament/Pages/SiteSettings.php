<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected static ?int $navigationSort = 1;

    /** @var array<string,mixed>|null */
    public ?array $data = [];

    private const KEYS = ['site_name', 'site_short_name', 'tagline', 'logo', 'logo_white', 'favicon', 'address', 'email', 'phone', 'facebook', 'instagram', 'contact_recipient'];

    public function mount(): void
    {
        $values = [];
        foreach (self::KEYS as $k) {
            $values[$k] = Setting::get($k);
        }
        $this->form->fill($values);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Organisation')->columns(2)->schema([
                TextInput::make('site_name')->label('Full name')->required(),
                TextInput::make('site_short_name')->label('Short name'),
                TextInput::make('tagline')->columnSpanFull(),
            ]),
            Section::make('Logos')->columns(3)->schema([
                FileUpload::make('logo')->image()->disk('public')->directory('uploads/branding'),
                FileUpload::make('logo_white')->label('Logo on dark backgrounds')->image()->disk('public')->directory('uploads/branding'),
                FileUpload::make('favicon')->label('Browser tab icon')->image()->disk('public')->directory('uploads/branding'),
            ]),
            Section::make('Contact details')->description('Used in page titles and for reference. The header and footer text itself is edited under Website › Header & footer.')->columns(2)->schema([
                TextInput::make('address')->columnSpanFull(),
                TextInput::make('email')->email(),
                TextInput::make('phone'),
                TextInput::make('facebook')->url(),
                TextInput::make('instagram')->url(),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([Action::make('save')->label('Save settings')->submit('save')]),
                ]),
        ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $k => $v) {
            Setting::put($k, $v);
        }
        Notification::make()->title('Settings saved')->success()->send();
    }
}
