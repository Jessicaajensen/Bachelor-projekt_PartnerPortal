<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\Upload;
use App\Models\UploadRow;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UploadSendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoDataSeeder::class);
    }

    private function raekke(array $overstyr = [], int $nr = 1): array
    {
        return array_merge([
            'sku' => 'S-00' . $nr,
            'name' => 'Testur ' . $nr,
            'brand' => 'Nordlys',
            'ean' => '200300000000' . $nr,
            'recommended_price' => '1999,50',
        ], $overstyr);
    }

    private function opretUpload(int $partnerId, int $brugerId, array $raekker, bool $sendt = false): Upload
    {
        $upload = Upload::create([
            'partner_id' => $partnerId,
            'user_id' => $brugerId,
            'filename' => 'test.csv',
            'status' => $sendt ? 'sent' : 'uploaded',
        ]);

        if ($sendt) {
            $upload->sent_at = now();
            $upload->save();
        }

        foreach ($raekker as $i => $data) {
            UploadRow::create([
                'upload_id' => $upload->id,
                'row_number' => $i + 1,
                'data' => $data,
            ]);
        }

        return $upload;
    }

    public function test_upload_uden_fejl_kan_sendes(): void
    {
        $anna = User::where('email', 'anna@nordlys.test')->firstOrFail();

        $upload = $this->opretUpload($anna->partner_id, $anna->id, [$this->raekke([], 1), $this->raekke([], 2)]);

        $response = $this->actingAs($anna)->post('/uploads/' . $upload->id . '/send');

        $response->assertRedirect();
        $upload->refresh();
        $this->assertNotNull($upload->sent_at);
        $this->assertSame('sent', $upload->status);
    }

    public function test_upload_med_fejl_kan_ikke_sendes(): void
    {
        $anna = User::where('email', 'anna@nordlys.test')->firstOrFail();

        $upload = $this->opretUpload($anna->partner_id, $anna->id, [$this->raekke(['brand' => ''], 1)]);

        $response = $this->actingAs($anna)->post('/uploads/' . $upload->id . '/send');

        $response->assertSessionHas('error');
        $upload->refresh();
        $this->assertNull($upload->sent_at);
    }

    public function test_sendt_upload_kan_ikke_rettes(): void
    {
        $anna = User::where('email', 'anna@nordlys.test')->firstOrFail();

        $upload = $this->opretUpload($anna->partner_id, $anna->id, [$this->raekke([], 1)], true);
        $raekke = $upload->rows()->firstOrFail();

        $response = $this->actingAs($anna)->put('/uploads/' . $upload->id, [
            'rows' => [$raekke->id => ['brand' => 'Aendret']],
        ]);

        $response->assertForbidden();
        $raekke->refresh();
        $this->assertSame('Nordlys', $raekke->data['brand']);
    }

    public function test_partner_kan_ikke_sende_anden_partners_upload(): void
    {
        $anna = User::where('email', 'anna@nordlys.test')->firstOrFail();

        $andenPartner = Partner::where('id', '!=', $anna->partner_id)->firstOrFail();
        $andenBruger = User::where('partner_id', $andenPartner->id)->first();

        $upload = $this->opretUpload(
            $andenPartner->id,
            $andenBruger ? $andenBruger->id : $anna->id,
            [$this->raekke([], 1)]
        );

        $response = $this->actingAs($anna)->post('/uploads/' . $upload->id . '/send');

        $response->assertNotFound();
        $upload->refresh();
        $this->assertNull($upload->sent_at);
    }
}