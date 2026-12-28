<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsSiteTexts;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Schema $form
 */
class EditSiteTexts extends Page
{
    use EditsSiteTexts;

    // The homepage has its own screen, see Appearance.
    private const KEYS = [
        'about.title', 'about.intro', 'about.body', 'app.title', 'app.text',
        'contact.address', 'contact.phone', 'contact.email',
    ];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?int $navigationSort = 2;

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
        $this->form->fill(['texts' => self::savedTexts(self::KEYS)]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make()
                ->description(__('admin.help.site_texts'))
                ->schema([self::textFields(self::KEYS)]),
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
        self::storeTexts(self::KEYS, $this->form->getState()['texts'] ?? []);

        Notification::make()->title(__('admin.messages.saved'))->success()->send();
    }
}
