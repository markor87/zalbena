<?php

namespace Tests\Feature;

use App\Models\PodnosiocZalbe;
use App\Models\User;
use App\Models\Zalba;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Testovi rade nad radnom bazom, u kojoj vec postoje desetine hiljada zalbi.
 * Zato nijedna tvrdnja ne sme da racuna na prazan sto: svaki test svoje redove
 * obelezi jedinstvenim markerom i tvrdnje suzava na njih, kroz pretragu ili
 * filter po podnosiocu.
 */
class ZalbaApiTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    /**
     * Niz koji ne postoji ni u jednom postojecem redu, pa pretraga po njemu
     * vraca iskljucivo ono sto je test napravio.
     */
    private string $marker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
        $this->marker = 'TEST'.bin2hex(random_bytes(5));
    }

    public function test_lista_je_paginirana_po_deset(): void
    {
        $this->napraviZalbeSaMarkerom(12);

        $response = $this->actingAs($this->user)
            ->getJson('/api/zalbe?search='.$this->marker)
            ->assertOk();

        $this->assertCount(10, $response->json('data'));
        $this->assertSame(12, $response->json('total'));
    }

    public function test_lista_vraca_podnosioca_uz_zalbu(): void
    {
        $podnosilac = PodnosiocZalbe::factory()->create([
            'ime_podnosioca_zalbe' => 'Милан',
            'prezime_podnosioca_zalbe' => 'Радовановић',
        ]);
        Zalba::factory()->create(['podnosioci_zalbe' => $podnosilac->id]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/zalbe?podnosilac_id='.$podnosilac->id)
            ->assertOk();

        $this->assertSame(1, $response->json('total'));
        $this->assertSame('Милан', $response->json('data.0.podnosilac.ime_podnosioca_zalbe'));
    }

    public function test_pretraga_nalazi_po_imenu_i_prezimenu_zajedno(): void
    {
        $ime = 'Милан'.$this->marker;
        $prezime = 'Радовановић'.$this->marker;

        $podnosilac = PodnosiocZalbe::factory()->create([
            'ime_podnosioca_zalbe' => $ime,
            'prezime_podnosioca_zalbe' => $prezime,
        ]);
        Zalba::factory()->create(['podnosioci_zalbe' => $podnosilac->id]);
        $this->napraviZalbeSaMarkerom(3);

        $response = $this->actingAs($this->user)
            ->getJson('/api/zalbe?search='.urlencode($ime.' '.$prezime))
            ->assertOk();

        $this->assertSame(1, $response->json('total'));
    }

    public function test_pretraga_nalazi_po_prijemnom_broju(): void
    {
        $prijemniBroj = $this->marker.'-123-45/2026';

        Zalba::factory()->create(['prijemni_broj' => $prijemniBroj]);
        $this->napraviZalbeSaMarkerom(3);

        $response = $this->actingAs($this->user)
            ->getJson('/api/zalbe?search='.urlencode($this->marker.'-123-45'))
            ->assertOk();

        $this->assertSame(1, $response->json('total'));
        $this->assertSame($prijemniBroj, $response->json('data.0.prijemni_broj'));
    }

    public function test_filter_po_podnosiocu(): void
    {
        $podnosilac = PodnosiocZalbe::factory()->create();
        Zalba::factory()->count(2)->create(['podnosioci_zalbe' => $podnosilac->id]);
        $this->napraviZalbeSaMarkerom(3);

        $response = $this->actingAs($this->user)
            ->getJson('/api/zalbe?podnosilac_id='.$podnosilac->id)
            ->assertOk();

        $this->assertSame(2, $response->json('total'));
    }

    public function test_kreiranje_zalbe(): void
    {
        $podnosilac = PodnosiocZalbe::factory()->create();
        $prijemniBroj = $this->marker.'-999-01/2026';

        $this->actingAs($this->user)->postJson('/api/zalbe', [
            'prijemni_broj' => $prijemniBroj,
            'datum_prijema_zalbe' => '2026-01-15',
            'podnosioci_zalbe' => $podnosilac->id,
            'status_zalbe' => 'Нерешен',
            'naknada' => 1500.50,
        ])->assertCreated()->assertJsonPath('prijemni_broj', $prijemniBroj);

        $this->assertDatabaseHas('zalbe', [
            'prijemni_broj' => $prijemniBroj,
            'status_zalbe' => 'Нерешен',
        ]);
    }

    public function test_kreiranje_zahteva_prijemni_broj_i_datum_prijema(): void
    {
        $preUpisa = Zalba::count();

        $this->actingAs($this->user)
            ->postJson('/api/zalbe', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['prijemni_broj', 'datum_prijema_zalbe']);

        $this->assertSame($preUpisa, Zalba::count(), 'Odbijen zahtev je ipak nesto upisao.');
    }

    public function test_kreiranje_odbija_neispravan_datum(): void
    {
        $this->actingAs($this->user)->postJson('/api/zalbe', [
            'prijemni_broj' => $this->marker.'-999-02/2026',
            'datum_prijema_zalbe' => 'nije datum',
        ])->assertStatus(422)->assertJsonValidationErrors('datum_prijema_zalbe');
    }

    public function test_izmena_zalbe(): void
    {
        $zalba = Zalba::factory()->create(['status_zalbe' => 'Нерешен']);

        $this->actingAs($this->user)
            ->putJson('/api/zalbe/'.$zalba->id, ['status_zalbe' => 'Решен'])
            ->assertOk()
            ->assertJsonPath('status_zalbe', 'Решен');

        $this->assertDatabaseHas('zalbe', ['id' => $zalba->id, 'status_zalbe' => 'Решен']);
    }

    public function test_brisanje_zalbe(): void
    {
        $zalba = Zalba::factory()->create();

        $this->actingAs($this->user)
            ->deleteJson('/api/zalbe/'.$zalba->id)
            ->assertOk();

        $this->assertDatabaseMissing('zalbe', ['id' => $zalba->id]);
    }

    public function test_nepostojeca_zalba_vraca_404(): void
    {
        $nepostojeciId = ((int) Zalba::max('id')) + 1000;

        $this->actingAs($this->user)
            ->getJson('/api/zalbe/'.$nepostojeciId)
            ->assertNotFound();
    }

    /**
     * Datumske kolone su DATE u bazi, pa u odgovoru moraju da budu obican
     * datum. Dok su bile kastovane u 'date', Laravel ih je serijalizovao kao
     * trenutak u UTC-u: 2026-11-30 je postajalo 2026-11-29T23:00:00Z, jer je
     * app.timezone Europe/Belgrade. Detalji su to vracali u lokalnu zonu i
     * prikazivali tacan dan, a forma za izmenu je uzimala deo pre 'T' i
     * prikazivala dan ranije.
     */
    public function test_datum_se_vraca_kao_obican_datum_bez_zone(): void
    {
        $zalba = Zalba::factory()->create([
            'datum_prijema_zalbe' => '2026-11-30',
            'datum_isticanja_donosenje' => '2026-12-30',
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/zalbe/'.$zalba->id)
            ->assertOk();

        $this->assertSame('2026-11-30', $response->json('datum_prijema_zalbe'));
        $this->assertSame('2026-12-30', $response->json('datum_isticanja_donosenje'));
    }

    /**
     * Forma za izmenu puni polja onim sto je API vratio i to isto salje nazad.
     * Dok je datum stizao kao UTC trenutak, svako cuvanje ga je pomeralo dan
     * unazad - i to kumulativno, pri svakoj sledecoj izmeni.
     */
    public function test_izmena_bez_diranja_datuma_ne_pomera_datum(): void
    {
        $zalba = Zalba::factory()->create(['datum_prijema_zalbe' => '2026-11-30']);

        $izOdgovora = $this->actingAs($this->user)
            ->getJson('/api/zalbe/'.$zalba->id)
            ->assertOk()
            ->json('datum_prijema_zalbe');

        $this->actingAs($this->user)
            ->putJson('/api/zalbe/'.$zalba->id, ['datum_prijema_zalbe' => $izOdgovora])
            ->assertOk();

        $uBazi = DB::table('zalbe')->where('id', $zalba->id)->value('datum_prijema_zalbe');

        $this->assertSame('2026-11-30', substr((string) $uBazi, 0, 10));
    }
    /**
     * Zalbe cije prijemne brojeve pretraga sigurno nadje, i to samo njih.
     */
    private function napraviZalbeSaMarkerom(int $koliko): void
    {
        for ($i = 1; $i <= $koliko; $i++) {
            Zalba::factory()->create([
                'prijemni_broj' => $this->marker.'-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT).'/2026',
            ]);
        }
    }
}
