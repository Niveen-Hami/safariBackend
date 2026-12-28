<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsSiteTexts;
use App\Models\Destination;
use App\Models\Setting;
use App\Support\Homepage;
use App\Support\PhotoStore;
use App\Support\Theme;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * @property-read Schema $form
 */
class Appearance extends Page
{
    use EditsSiteTexts;

    private const TEXTS = [
        'name' => ['site.name'],
        'hero' => ['home.title', 'home.intro', 'home.button', 'home.link'],
        'home' => [
            'home.map_title', 'home.map_text', 'home.season_title', 'home.picks_title', 'home.region',
            'home.picks_all', 'home.businesses_title', 'home.businesses_all', 'home.ways_title', 'home.ways_all',
        ],
    ];

    private const PICTURES = ['logo', 'logo_dark', 'favicon', 'banner', 'banner_mobile'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'appearance';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.site');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.models.appearance');
    }

    public function getTitle(): string
    {
        return __('admin.models.appearance');
    }

    /** @return array<Action> */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('open')
                ->label(__('admin.actions.view_on_site'))
                ->color('gray')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->url(fn () => route('home', ['locale' => app()->getLocale()]), true),
        ];
    }

    public function mount(): void
    {
        $this->form->fill([
            'colors' => Theme::colors(),
            ...array_map(fn (string $key) => Setting::read($key), array_combine(self::PICTURES, self::PICTURES)),
            'logo_with_name' => Setting::read('logo_with_name', true),
            'hero' => Homepage::hero(),
            'sections' => Homepage::sections(),
            'picks' => Setting::read('picks', []),
            'strips' => Setting::read('strips', []),
            'texts' => self::savedTexts(array_merge(...array_values(self::TEXTS))),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->columns(1)->components([
            Tabs::make('appearance')->persistTabInQueryString()->tabs([
                Tab::make(__('admin.tabs.colors'))->schema(self::colors()),
                Tab::make(__('admin.tabs.logo'))->columns(2)->schema(self::logo()),
                Tab::make(__('admin.tabs.hero'))->schema(self::hero()),
                Tab::make(__('admin.tabs.home'))->schema(self::home()),
                Tab::make(__('admin.tabs.strips'))->columns(2)->schema(self::strips()),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([
                    Action::make('save')->label(__('admin.actions.save'))->submit('save')->keyBindings(['mod+s']),
                ])]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (self::PICTURES as $key) {
            self::replacePicture(Setting::read($key), $state[$key] ?? null);
            Setting::write($key, $state[$key] ?? null);
        }

        $strips = array_filter($state['strips'] ?? []);

        foreach (Setting::read('strips', []) as $name => $path) {
            self::replacePicture($path, $strips[$name] ?? null);
        }

        Setting::write('strips', $strips);
        Setting::write('colors', Theme::clean($state['colors']));
        Setting::write('logo_with_name', $state['logo_with_name']);
        Setting::write('hero', ['shade' => (int) $state['hero']['shade']] + $state['hero']);
        Setting::write('sections', array_values($state['sections']));
        Setting::write('picks', array_map(intval(...), array_values($state['picks'] ?? [])));
        self::storeTexts(array_merge(...array_values(self::TEXTS)), $state['texts'] ?? []);

        Notification::make()->title(__('admin.messages.saved'))->success()->send();
    }

    private static function replacePicture(?string $old, ?string $new): void
    {
        if ($old && $old !== $new) {
            PhotoStore::delete($old);
        }
    }

    private static function colors(): array
    {
        $picker = fn (string $name) => ColorPicker::make("colors.$name")
            ->label(__('admin.colors.'.$name))
            ->regex('/^#[0-9a-fA-F]{6}$/')
            ->required()
            ->extraInputAttributes(['dir' => 'ltr'])
            ->live(debounce: 400);

        return [
            Actions::make(array_map(
                fn (string $palette) => Action::make('palette-'.$palette)
                    ->label(__('admin.palettes.'.$palette))
                    ->color('gray')
                    ->action(function (Set $set) use ($palette) {
                        $governorates = $palette === 'kilim' ? config('theme.governorates') : [];

                        foreach (config("theme.palettes.$palette") + $governorates as $name => $color) {
                            $set("colors.$name", $color);
                        }
                    }),
                array_keys(config('theme.palettes')),
            ))->label(__('admin.sections.palettes')),
            View::make('filament.palette-preview')
                ->viewData(fn (Get $get) => ['colors' => Theme::clean((array) $get('colors'))]),
            Section::make(__('admin.sections.main_colors'))->columns(3)
                ->schema(array_map($picker, array_keys(config('theme.palettes.kilim')))),
            Section::make(__('admin.sections.governorate_colors'))->columns(4)
                ->schema(array_map($picker, array_keys(config('theme.governorates')))),
        ];
    }

    private static function logo(): array
    {
        return [
            self::picture('logo'),
            self::picture('logo_dark'),
            self::picture('favicon'),
            Toggle::make('logo_with_name')->label(__('admin.fields.logo_with_name'))->inline(false),
            self::textFields(self::TEXTS['name']),
        ];
    }

    private static function hero(): array
    {
        $targets = collect(config('theme.targets'))->map(fn (string $route, string $target) => __('site.nav.'.$target));

        return [
            Section::make(__('admin.sections.texts'))->description(__('admin.help.site_texts'))->schema([self::textFields(self::TEXTS['hero'])]),
            Section::make(__('admin.sections.banner'))->description(__('admin.help.banner'))->columns(2)->schema([
                self::picture('banner'),
                self::picture('banner_mobile'),
                TextInput::make('hero.shade')
                    ->label(__('admin.fields.shade'))->helperText(__('admin.help.shade'))
                    ->integer()->minValue(0)->maxValue(90)->suffix('%')->required(),
                Toggle::make('hero.clock')->label(__('admin.fields.clock'))->inline(false),
            ]),
            Section::make(__('admin.sections.hero_links'))->columns(2)->schema([
                Select::make('hero.button')->label(__('admin.site_texts.home_button'))->options($targets)->selectablePlaceholder(false)->required(),
                Select::make('hero.link')->label(__('admin.site_texts.home_link'))->options($targets)->placeholder(__('admin.hidden')),
            ]),
        ];
    }

    private static function home(): array
    {
        return [
            Repeater::make('sections')
                ->label(__('admin.fields.sections'))
                ->helperText(__('admin.help.sections'))
                ->addable(false)->deletable(false)
                ->reorderableWithButtons()
                ->itemLabel(fn (array $state) => __('admin.home_sections.'.$state['key']))
                ->schema([
                    Hidden::make('key')->in(config('theme.sections')),
                    Toggle::make('visible')->label(__('admin.fields.visible')),
                ]),
            Select::make('picks')
                ->label(__('admin.fields.picks'))
                ->helperText(__('admin.help.picks'))
                ->options(fn () => Destination::visible()->get()->pluck('name', 'id'))
                ->multiple()->reorderable()->searchable()->maxItems(6),
            Section::make(__('admin.sections.texts'))->description(__('admin.help.season_title'))->schema([self::textFields(self::TEXTS['home'])]),
        ];
    }

    private static function strips(): array
    {
        return array_map(
            fn (string $name) => self::upload("strips.$name", 25600)
                ->label($name === 'main' ? __('admin.fields.main_strip') : __('admin.colors.'.$name))
                ->helperText($name === 'main' ? __('admin.help.strips') : null),
            ['main', ...array_keys(config('theme.governorates'))],
        );
    }

    private static function picture(string $key): FileUpload
    {
        return self::upload($key, 12288)->label(__('admin.fields.'.$key))->helperText(__('admin.help.'.$key));
    }

    private static function upload(string $name, int $maxKilobytes): FileUpload
    {
        return FileUpload::make($name)
            ->disk('public')
            ->visibility('public')
            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
            ->maxSize($maxKilobytes)
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file) => PhotoStore::put($file->getRealPath(), 'appearance'));
    }
}
