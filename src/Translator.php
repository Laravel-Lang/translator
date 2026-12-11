<?php

declare(strict_types=1);

namespace LaravelLang\Translator;

use const JSON_THROW_ON_ERROR;
use const JSON_UNESCAPED_UNICODE;

use LaravelLang\Exceptions\EmptyTranslationResponseException;
use LaravelLang\Exceptions\MissingTargetLanguageException;
use LaravelLang\LocaleList\Locale;
use LaravelLang\LocaleNames\LocaleData;

use function is_string;
use function json_encode;
use function trim;

class Translator
{
    public function __construct(protected TranslationAgent $agent) {}

    public function translate(string $text, Locale|LocaleData|string $language): string
    {
        $language = $this->normalizeLanguage($language);

        if (trim($text) === '') {
            return $text;
        }

        $response    = $this->agent->prompt($this->makePrompt($text, $language));
        $translation = $response['translation'] ?? null;

        if (! is_string($translation) || trim($translation) === '') {
            throw new EmptyTranslationResponseException;
        }

        return $translation;
    }

    protected function normalizeLanguage(Locale|LocaleData|string $language): string
    {
        $code = match (true) {
            $language instanceof Locale     => $language->value,
            $language instanceof LocaleData => $language->code,
            default                         => $language,
        };

        if (trim($code) === '') {
            throw new MissingTargetLanguageException;
        }

        return $code;
    }

    protected function makePrompt(string $text, string $language): string
    {
        return json_encode(['language' => $language, 'text' => $text], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
