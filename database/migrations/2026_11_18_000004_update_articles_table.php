<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Blog\Models\Article;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Il titolo non e' unico: e' un testo tradotto (JSON it/en) e due articoli possono avere lo stesso titolo
 * (per esempio due articoli "Perche' ha vinto" generati dall'AI per mercati simili). L'unicita' la garantisce lo slug.
 * Prima il secondo articolo con lo stesso titolo andava in "Duplicate entry ... articles_title_unique".
 * Forward-only: toglie solo l'indice.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Article::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if ($this->getConn()->hasIndex($this->getTable(), 'articles_title_unique')) {
                $table->dropUnique('articles_title_unique');
            }
            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }
};
