<?php

declare(strict_types=1);

namespace Modules\Blog\Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Modules\Xot\Tests\XotBaseTestCase;

/**
 * Base test case for Blog module.
 *
 * DatabaseTransactions only — never RefreshDatabase (shared MariaDB `*_test`
 * hosts Fixcity `categories`/`tickets`; migrate:fresh would replace them with
 * Blog schema).
 */
abstract class TestCase extends XotBaseTestCase
{
    use DatabaseTransactions;

    /** @var list<string> */
    protected $connectionsToTransact = ['blog', 'comment', 'mariadb', 'user'];

    /**
     * Il trait DatabaseTransactions ridefinisce connectionsToTransact() e nasconderebbe quello di XotBaseTestCase
     * (connessioni non configurate saltate, una transazione per connessione fisica).
     *
     * @return array<int, string|null>
     */
    protected function connectionsToTransact()
    {
        return parent::connectionsToTransact();
    }

    /**
     * Salta il test se il tema attivo non registra la view indicata
     * (es. i blocchi Novita/Eventi esistono solo nel tema Sixteen).
     * Il nome arriva come string generica: il namespace `pub_theme` è risolto
     * solo a runtime, quindi non è verificabile staticamente.
     */
    protected function skipUnlessThemeView(string $view): void
    {
        if (! view()->exists($view)) {
            $this->markTestSkipped(sprintf('Il tema attivo non ha la view [%s].', $view));
        }
    }
}
