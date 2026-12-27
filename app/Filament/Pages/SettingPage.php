<?php

declare(strict_types=1);

namespace Modules\Blog\Filament\Pages;

use Modules\Blog\Datas\BlogConfigData;
use Modules\Xot\Filament\Pages\BaseSettingPage;

/**
 * Impostazioni di Blog (`config/{tenant}/blog.php`), solo super-admin. Pagina senza campi: BlogConfigData e' vuota di
 * proposito (vedi la classe).
 *
 * @see BlogConfigData
 */
final class SettingPage extends BaseSettingPage
{
    /**
     * @return array<string, never>
     */
    #[\Override]
    protected function getFormSchema(): array
    {
        return [];
    }
}
