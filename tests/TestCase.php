<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Trejtovi koji brisu ili iznova grade semu pre testa.
     *
     * RefreshDatabase i DatabaseMigrations pokrecu migrate:fresh, sto je DROP
     * svih tabela; DatabaseTruncation prazni sve tabele. Testovi rade nad
     * radnom bazom zalbena, pa nijedan od njih ne sme da se pojavi.
     */
    private const ZABRANJENI_TREJTOVI = [
        RefreshDatabase::class,
        DatabaseMigrations::class,
        DatabaseTruncation::class,
    ];

    protected function setUp(): void
    {
        // Mora pre parent::setUp(): ti trejtovi rade svoj posao unutar
        // parent::setUp(), pa provera posle toga ne bi nista spasila.
        $this->odbijProdukcijskoOkruzenje();
        $this->odbijTrejtoveKojiBriseBazu();

        parent::setUp();

        // Aplikacija je SPA: axios uvek posalje Referer sa istog hosta, pa
        // Sanctum-ov EnsureFrontendRequestsAreStateful ukljuci sesiju za /api
        // rute. Testni klijent ne salje to zaglavlje, pa bi bez ovoga svaki
        // poziv koji dira sesiju pao na "Session store not set on request".
        $this->withHeader('Referer', config('app.url'));
    }

    /**
     * Sprecava slucajno pokretanje testova na produkcijskom serveru.
     *
     * phpunit.xml postavlja APP_ENV=testing u procesu, pa se proverava stvarni
     * APP_ENV iz .env fajla pre bilo kakvog pristupa bazi.
     */
    private function odbijProdukcijskoOkruzenje(): void
    {
        $envFajl = dirname(__DIR__).DIRECTORY_SEPARATOR.'.env';
        if (! is_file($envFajl)) {
            return;
        }

        $sadrzaj = (string) file_get_contents($envFajl);
        if (preg_match('/^\s*APP_ENV\s*=\s*["\']?production["\']?\s*$/mi', $sadrzaj) === 1) {
            throw new RuntimeException(
                'Testovi su zaustavljeni jer je u .env fajlu postavljeno APP_ENV=production. '.
                'Testove ne treba pokretati na produkcijskoj bazi.'
            );
        }
    }

    /**
     * Zastita od brisanja radne baze.
     *
     * Testovi idu na bazu zalbena na 10.15.32.77, u kojoj su pravi podaci.
     * Izolacija se dobija iskljucivo transakcijom koja se vraca unazad
     * (DatabaseTransactions), nikada brisanjem i obnavljanjem seme. Druga,
     * nezavisna brana je u AppServiceProvider-u: on odbija migrate:fresh,
     * migrate:refresh, migrate:reset i db:wipe prema svakom cilju.
     */
    private function odbijTrejtoveKojiBriseBazu(): void
    {
        $trejtovi = class_uses_recursive(static::class);

        foreach (self::ZABRANJENI_TREJTOVI as $zabranjeni) {
            if (! in_array($zabranjeni, $trejtovi, true)) {
                continue;
            }

            throw new RuntimeException(
                sprintf(
                    'Test %s koristi %s, koji brise ili iznova gradi semu baze. '.
                    'Testovi rade nad radnom bazom, pa je dozvoljen samo %s. '.
                    'Zaustavljeno pre bilo kakve izmene baze.',
                    static::class,
                    class_basename($zabranjeni),
                    class_basename(\Illuminate\Foundation\Testing\DatabaseTransactions::class)
                )
            );
        }
    }
}
