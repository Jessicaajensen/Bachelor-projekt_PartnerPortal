<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\Upload;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UploadIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoDataSeeder::class);
    }

    private function opretUploads(User $anna): array
    {
        $andenPartner = Partner::where('id', '!=', $anna->partner_id)->firstOrFail();
        $andenBruger = User::where('partner_id', $andenPartner->id)->first();

        $egen = Upload::create([
            'partner_id' => $anna->partner_id,
            'user_id' => $anna->id,
            'filename' => 'annas-fil.csv',
            'status' => 'uploaded',
        ]);

        $anden = Upload::create([
            'partner_id' => $andenPartner->id,
            'user_id' => $andenBruger ? $andenBruger->id : $anna->id,
            'filename' => 'andens-fil.csv',
            'status' => 'uploaded',
        ]);

        return [$egen, $anden];
    }

    public function test_partner_ser_kun_egne_uploads(): void
    {
        $anna = User::where('email', 'anna@nordlys.test')->firstOrFail();

        $this->opretUploads($anna);

        $response = $this->actingAs($anna)->get('/uploads');

        $response->assertOk();
        $response->assertSee('annas-fil.csv');
        $response->assertDontSee('andens-fil.csv');
    }

    public function test_partner_faar_404_paa_anden_partners_upload(): void
    {
        $anna = User::where('email', 'anna@nordlys.test')->firstOrFail();

        [$egen, $anden] = $this->opretUploads($anna);

        $response = $this->actingAs($anna)->get('/uploads/' . $anden->id);

        $response->assertNotFound();
    }
}