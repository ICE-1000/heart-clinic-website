<?php

namespace App\Filament\Forms;

use App\Models\Category;
use App\Support\Blocks\BlockEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;

/**
 * The "Content" editor for block-built pages and the header/footer:
 * every heading, paragraph, button, image… on the page, in page order.
 */
class BlockContentEditor
{
    public static function make(string $name = 'content_rows'): Repeater
    {
        $is = fn (string ...$types) => fn (Get $get) => in_array($get('type'), $types, true);

        return Repeater::make($name)
            ->label('Page content')
            ->helperText('Every piece of text, image and link on this page, from top to bottom. The layout and styling stay as they are.')
            ->addable(false)
            ->deletable(false)
            ->reorderable(false)
            ->collapsible()
            ->collapsed()
            ->itemLabel(fn (array $state): string => BlockEditor::summary($state))
            ->schema([
                Hidden::make('block_id'),
                Hidden::make('type'),

                // headings, boxes, counters
                TextInput::make('title')->label('Title')->visible($is('heading', 'icon_box', 'image_box', 'counter')),
                Select::make('tag')->label('Heading level')->options(['h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'p' => 'Paragraph', 'div' => 'Plain'])
                    ->visible($is('heading')),
                Textarea::make('description')->label('Description')->rows(3)->visible($is('icon_box', 'image_box')),

                // rich text
                RichEditor::make('html_rich')->label('Text')->visible($is('text'))
                    ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('uploads/editor'),
                Textarea::make('html_raw')->label('HTML')->rows(12)->visible($is('html'))
                    ->helperText('Raw HTML kept from the original page. Edit with care.')
                    ->extraInputAttributes(['style' => 'font-family: monospace; font-size: 12px']),

                // button
                TextInput::make('text')->label('Button text')->visible($is('button')),

                // images
                FileUpload::make('src')->label('Image')->image()->disk('public')->directory('uploads/'.date('Y/m'))
                    ->imageEditor()->visible($is('image')),
                TextInput::make('alt')->label('Alternative text (for screen readers)')->visible($is('image')),
                FileUpload::make('box_image')->label('Image')->image()->disk('public')->directory('uploads/'.date('Y/m'))->visible($is('image_box')),
                FileUpload::make('images')->label('Images')->image()->multiple()->reorderable()->appendFiles()
                    ->disk('public')->directory('uploads/'.date('Y/m'))->panelLayout('grid')->visible($is('image_carousel', 'gallery')),

                // links
                Grid::make(3)->schema([
                    TextInput::make('link_url')->label('Link')->placeholder('/contact or https://…')->columnSpan(2),
                    Toggle::make('link_new_tab')->label('Open in new tab')->inline(false),
                ])->visible($is('heading', 'button', 'image', 'icon_box', 'image_box')),

                // counter
                Grid::make(3)->schema([
                    TextInput::make('prefix'),
                    TextInput::make('end')->label('Number')->numeric(),
                    TextInput::make('suffix'),
                ])->visible($is('counter')),

                // lists
                Repeater::make('items_list')->label('List items')->visible($is('icon_list'))
                    ->schema([
                        TextInput::make('text')->required(),
                        TextInput::make('icon')->placeholder('fas fa-check-circle'),
                        TextInput::make('link_url')->label('Link'),
                    ])->columns(3)->itemLabel(fn (array $state) => $state['text'] ?? null)->collapsed(),

                Repeater::make('items_faq')->label('Questions')->visible($is('accordion'))
                    ->schema([
                        TextInput::make('title')->label('Question')->required(),
                        RichEditor::make('content')->label('Answer'),
                        Toggle::make('open')->label('Open by default'),
                    ])->itemLabel(fn (array $state) => $state['title'] ?? null)->collapsed(),

                Repeater::make('items_testimonials')->label('Testimonials')->visible($is('testimonials'))
                    ->schema([
                        Textarea::make('text')->label('Quote')->rows(3)->required(),
                        Grid::make(2)->schema([
                            TextInput::make('name')->required(),
                            TextInput::make('designation')->label('Role / location'),
                        ]),
                        FileUpload::make('photo')->image()->avatar()->disk('public')->directory('uploads/'.date('Y/m')),
                    ])->itemLabel(fn (array $state) => $state['name'] ?? null)->collapsed(),

                Repeater::make('items_social')->label('Social links')->visible($is('social_icons'))
                    ->schema([
                        Select::make('icon')->options([
                            'fab fa-facebook-f' => 'Facebook', 'fab fa-instagram' => 'Instagram', 'fab fa-tiktok' => 'TikTok',
                            'fab fa-x-twitter' => 'X / Twitter', 'fab fa-twitter' => 'Twitter (old logo)', 'fab fa-linkedin-in' => 'LinkedIn',
                            'fab fa-youtube' => 'YouTube', 'fab fa-whatsapp' => 'WhatsApp',
                        ])->required(),
                        TextInput::make('link_url')->label('Link')->url()->required(),
                        Hidden::make('key'),
                    ])->columns(2)->itemLabel(fn (array $state) => $state['label'] ?? null),

                // media
                TextInput::make('url')->label('Video link (YouTube or Vimeo)')->url()->visible($is('video')),
                Grid::make(3)->schema([
                    TextInput::make('address')->label('Map location')->columnSpan(2),
                    TextInput::make('zoom')->numeric()->minValue(1)->maxValue(20),
                ])->visible($is('map')),

                // dynamic
                Select::make('category')->label('Show documents from')
                    ->options(fn () => Category::where('type', 'download')->pluck('name', 'slug'))
                    ->placeholder('All documents')->visible($is('downloads')),
                TextInput::make('count')->label('Number of posts')->numeric()->minValue(1)->maxValue(24)->visible($is('post_grid')),
                TextInput::make('button_text')->label('Button text')->visible($is('post_grid')),
            ]);
    }

    /** Field names that differ per block type in the form (Filament needs unique names). */
    private const RENAMES = [
        'text' => ['html' => 'html_rich'],
        'html' => ['html' => 'html_raw'],
        'icon_list' => ['items' => 'items_list'],
        'accordion' => ['items' => 'items_faq'],
        'testimonials' => ['items' => 'items_testimonials'],
        'social_icons' => ['items' => 'items_social'],
        'image_box' => ['image' => 'box_image'],
    ];

    /** Rows from BlockEditor::flatten() -> form state. */
    public static function toForm(array $rows): array
    {
        return array_map(function ($r) {
            foreach (self::RENAMES[$r['type'] ?? ''] ?? [] as $from => $to) {
                if (array_key_exists($from, $r)) {
                    $r[$to] = $r[$from];
                    unset($r[$from]);
                }
            }

            return $r;
        }, $rows);
    }

    /** Form state -> rows for BlockEditor::apply(). */
    public static function fromForm(array $rows): array
    {
        return array_values(array_map(function ($r) {
            foreach (self::RENAMES[$r['type'] ?? ''] ?? [] as $from => $to) {
                if (array_key_exists($to, $r)) {
                    $r[$from] = is_array($r[$to]) && $from === 'items' ? array_values($r[$to]) : $r[$to];
                }
            }
            foreach (['html_rich', 'html_raw', 'items_list', 'items_faq', 'items_testimonials', 'items_social', 'box_image'] as $k) {
                unset($r[$k]);
            }
            if (isset($r['images']) && is_array($r['images'])) {
                $r['images'] = array_values($r['images']);
            }

            return $r;
        }, $rows));
    }
}
