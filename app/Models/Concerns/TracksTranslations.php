<?php

namespace App\Models\Concerns;

trait TracksTranslations
{
    /**
     * Fields that must be filled before a language counts as translated.
     *
     * @return list<string>
     */
    abstract public function requiredTranslations(): array;

    /** @return 'missing'|'draft'|'reviewed' */
    public function translationState(string $locale): string
    {
        foreach ($this->requiredTranslations() as $field) {
            if (blank($this->getTranslation($field, $locale, false))) {
                return 'missing';
            }
        }

        return data_get($this->translation_status, $locale) === 'reviewed' ? 'reviewed' : 'draft';
    }

    /** @return list<string> */
    public function missingLocales(): array
    {
        return array_values(array_filter(
            array_keys(config('locales.supported')),
            fn (string $locale) => $this->translationState($locale) === 'missing',
        ));
    }
}
