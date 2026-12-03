<?php

namespace Tests\Unit;

use App\Services\RowValidator;
use Tests\TestCase;

class RowValidatorTest extends TestCase
{
    private function gyldigRaekke(array $overstyr = []): array
    {
        return array_merge([
            'sku' => 'T-001',
            'name' => 'Testur',
            'brand' => 'Nordlys',
            'ean' => '2003000000001',
            'recommended_price' => '1999,50',
        ], $overstyr);
    }

    private function fejlFelter(array $raekke): array
    {
        $validator = new RowValidator();

        return collect($validator->validate($raekke))
            ->where('level', 'error')
            ->pluck('field')
            ->all();
    }

    public function test_gyldig_raekke_har_ingen_fejl(): void
    {
        $this->assertSame([], $this->fejlFelter($this->gyldigRaekke()));
    }

    public function test_hvert_paakraevet_felt_giver_fejl_naar_det_mangler(): void
    {
        foreach (['sku', 'name', 'brand', 'ean', 'recommended_price'] as $felt) {
            $fejl = $this->fejlFelter($this->gyldigRaekke([$felt => '']));

            $this->assertContains($felt, $fejl, "Feltet {$felt} burde give fejl, når det er tomt");
        }
    }

    public function test_ean_skal_vaere_13_cifre(): void
    {
        $this->assertNotContains('ean', $this->fejlFelter($this->gyldigRaekke(['ean' => '2003000000001'])));

        $this->assertContains('ean', $this->fejlFelter($this->gyldigRaekke(['ean' => '200300000001'])));
        $this->assertContains('ean', $this->fejlFelter($this->gyldigRaekke(['ean' => '20030000000012'])));
        $this->assertContains('ean', $this->fejlFelter($this->gyldigRaekke(['ean' => '20030000000AB'])));
    }

    public function test_ean_i_videnskabelig_notation_fra_excel_giver_fejl(): void
    {
        $this->assertContains('ean', $this->fejlFelter($this->gyldigRaekke(['ean' => '2,001E+12'])));
    }

    public function test_pris_accepterer_komma_og_punktum(): void
    {
        foreach (['1999,50', '1999.50', '100', '0,99'] as $pris) {
            $this->assertNotContains(
                'recommended_price',
                $this->fejlFelter($this->gyldigRaekke(['recommended_price' => $pris])),
                "Prisen {$pris} burde være gyldig"
            );
        }
    }

    public function test_pris_afviser_ugyldige_vaerdier(): void
    {
        foreach (['gratis', '0', '-5', '12,345', '1.999,50', '100 kr'] as $pris) {
            $this->assertContains(
                'recommended_price',
                $this->fejlFelter($this->gyldigRaekke(['recommended_price' => $pris])),
                "Prisen {$pris} burde give fejl"
            );
        }
    }

    public function test_dubletter_af_sku_i_filen_giver_fejl_paa_den_anden_raekke(): void
    {
        $raekker = [
            $this->gyldigRaekke(['sku' => 'T-001', 'ean' => '2003000000001']),
            $this->gyldigRaekke(['sku' => 'T-001', 'ean' => '2003000000002']),
        ];

        $fejl = (new RowValidator())->validateAll($raekker);

        $this->assertSame([], collect($fejl[0])->where('level', 'error')->all());
        $this->assertContains('sku', collect($fejl[1])->where('level', 'error')->pluck('field')->all());
    }

    public function test_dubletter_af_ean_i_filen_giver_fejl_paa_den_anden_raekke(): void
    {
        $raekker = [
            $this->gyldigRaekke(['sku' => 'T-001', 'ean' => '2003000000001']),
            $this->gyldigRaekke(['sku' => 'T-002', 'ean' => '2003000000001']),
        ];

        $fejl = (new RowValidator())->validateAll($raekker);

        $this->assertContains('ean', collect($fejl[1])->where('level', 'error')->pluck('field')->all());
    }

    public function test_manglende_kolonner_i_filen_bliver_fundet(): void
    {
        $validator = new RowValidator();

        $this->assertSame([], $validator->missingColumns(['sku', 'name', 'brand', 'ean', 'recommended_price']));

        $mangler = $validator->missingColumns(['sku', 'name']);

        $this->assertArrayHasKey('brand', $mangler);
        $this->assertArrayHasKey('ean', $mangler);
        $this->assertArrayHasKey('recommended_price', $mangler);
        $this->assertArrayNotHasKey('sku', $mangler);
    }
}