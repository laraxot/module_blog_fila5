<?php

declare(strict_types=1);

namespace Modules\Blog\Datas;

use Modules\Blog\Filament\Pages\SettingPage;
use Modules\Xot\Datas\Concerns\MakesFromTenantConfig;
use Spatie\LaravelData\Data;

/**
 * Impostazioni di Blog del tenant (`config/{tenant}/blog.php`): oggi nessuna. Vuota di proposito, come RatingConfigData:
 * il modulo non ha valori che chi gestisce il sito debba cambiare, e un campo che nessun codice legge sarebbe peggio
 * di nessun campo. Quando ne servira' uno, va aggiunto qui e letto dal codice con `BlogConfigData::make()`.
 *
 * @see SettingPage
 * @see Modules/Xot/tests/Unit/Filament/Pages/EveryModuleHasSettingPageTest.php
 */
final class BlogConfigData extends Data
{
    use MakesFromTenantConfig;
}
