# Laravel Lang Translator

Translate text with the [Laravel AI SDK](https://laravel.com/docs/ai-sdk#configuration).

```bash
composer require laravel-lang/translator
```

```php
use LaravelLang\Translator\Translator;

$text = app(Translator::class)->translate('Good morning', 'Italian');
```

The target language can be a name, locale code, `Locale`, or `LocaleData`.
See the [Translator documentation](https://laravel-lang.com/translator) for provider setup and automatic translations in Models.
