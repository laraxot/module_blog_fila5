<?php

declare(strict_types=1);

use Modules\Xot\Tests\XotBaseTestCase;

use function Safe\file_get_contents;

uses(XotBaseTestCase::class);

/*
 * `artisan optimize` (passo del deploy) lancia `view:cache`: compila ogni Blade e si ferma al primo errore. Un tag fisso
 * `<x-pub_theme::blocks.events.detail>` non compila nei temi che non hanno il blocco (techplanner = Two), e con
 * `set -e` + `--quiet` il deploy muore in silenzio. Il blocco va risolto a runtime e, se manca, la pagina e' 404.
 */
it('compiles the event detail page even when the active theme has no events block', function (): void {
    $compiler = app('blade.compiler');

    try {
        $compiler->compileString('<x-pub_theme::blocks.events.detail />');
        $this->markTestSkipped('Il tema attivo ha il blocco events.detail: il test non discrimina.');
    } catch (InvalidArgumentException) {
        // Il blocco manca nel tema attivo: e' la condizione da provare.
    }

    $page = dirname(__DIR__, 2).'/resources/views/pages/events/[slug].blade.php';

    expect(file_exists($page))->toBeTrue();
    expect(fn (): string => $compiler->compileString(file_get_contents($page)))->not->toThrow(InvalidArgumentException::class);
});
