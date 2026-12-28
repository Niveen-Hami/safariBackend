<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Translations;
use App\Models\SiteText;
use App\Support\PhotoStore;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Lang;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * @property-read Schema $form
 */
class EditSiteTexts extends Page
{
    private const BANNER = 'home.banner';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'site-texts';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.site');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.models.site_texts');
    }

    public function getTitle(): string
    {
        return __('admin.models.site_texts');
    }

    public function mount(): void
    {
        $saved = SiteText::all()->toBase()->keyBy('key');
        $texts = [];

        foreach ($saved->except(self::BANNER) as $key => $text) {
            foreach ($text->getTranslations('value') as $locale => $value) {
                $texts[self::field($key)][$locale] = $value;
            }
        }

        $this->form->fill([
            'texts' => $texts,
            'banner' => $saved->get(self::BANNER)?->getTranslation('value', 'en'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make(__('admin.sections.texts'))
                ->description(__('admin.help.site_texts'))
                ->schema([
                    Translations::tabs(fn (string $locale) => array_map(
                        fn (string $key) => Textarea::make('texts.'.self::field($key).'.'.$locale)
                            ->label(__('admin.site_texts.'.self::field($key)))
                            ->placeholder(Lang::get('content', locale: $locale)[$key] ?? Lang::get('content', locale: 'en')[$key])
                            ->autosize()
                            ->rows(2)
                            ->extraInputAttributes(Translations::direction($locale)),
                        self::keys(),
                    )),
                ]),
            Section::make(__('admin.sections.banner'))
                ->description(__('admin.help.banner'))
                ->schema([
                    FileUpload::make('banner')
                        ->hiddenLabel()
                        ->disk('public')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(12288)
                        ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file) => PhotoStore::put($file->getRealPath(), 'banner')),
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

        foreach (self::keys() as $key) {
            $this->store($key, array_filter($state['texts'][self::field($key)] ?? [], filled(...)));
        }

        $previous = SiteText::firstWhere('key', self::BANNER)?->getTranslation('value', 'en');
        $this->store(self::BANNER, array_filter(['en' => $state['banner'] ?? null]));

        if ($previous && $previous !== ($state['banner'] ?? null)) {
            PhotoStore::delete($previous);
        }

        Notification::make()->title(__('admin.messages.saved'))->success()->send();
    }

    /** @param  array<string, string>  $values */
    private function store(string $key, array $values): void
    {
        $text = SiteText::firstOrNew(['key' => $key]);

        if ($values === []) {
            $text->exists && $text->delete();

            return;
        }

        $text->replaceTranslations('value', $values)->save();
    }

    /** @return list<string> */
    private static function keys(): array
    {
        return array_keys(Lang::get('content', locale: 'en'));
    }

    /** Livewire reads a dot as nesting. */
    private static function field(string $key): string
    {
        return str_replace('.', '_', $key);
    }
}
