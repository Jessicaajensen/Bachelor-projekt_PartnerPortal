<?php

namespace Tests\Unit;

use App\Services\CsvReader;
use App\Services\RowValidator;
use Tests\TestCase;

class EksempelfilTest extends TestCase
{
    public function test_eksempelfil_giver_praecis_de_forventede_fejl(): void
    {
        $csv = (new CsvReader())->read(base_path('tests/Fixtures/excel-blandet.csv'));

        $issues = (new RowValidator())->validateAll($csv['rows']);

        $fejlPrRaekke = collect($issues)
            ->map(fn ($liste) => collect($liste)->where('level', 'error')->pluck('field')->values()->all())
            ->all();

        $forventet = [
            0 => [],
            1 => ['brand'],
            2 => [],
            3 => ['ean'],
            4 => ['sku'],
            5 => ['recommended_price'],
        ];

        $this->assertSame($forventet, $fejlPrRaekke);
    }
}