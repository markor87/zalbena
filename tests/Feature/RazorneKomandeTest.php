<?php

namespace Tests\Feature;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Tests\TestCase;

/**
 * Zabrana komandi koje brisu tabele.
 *
 * Testovi rade nad radnom bazom zalbena, pa migrate:fresh i rod moraju da
 * budu odbijeni pre izvrsavanja. Ovde se emituje isti dogadjaj koji Artisan
 * emituje pred pokretanje komande, pa se provera odigrava bez pokretanja
 * ijedne stvarne komande.
 */
class RazorneKomandeTest extends TestCase
{
    public static function razorneKomande(): array
    {
        return array_map(fn ($k) => [$k], [
            'migrate:fresh',
            'migrate:refresh',
            'migrate:reset',
            'db:wipe',
        ]);
    }

    #[DataProvider('razorneKomande')]
    public function test_razorna_komanda_je_odbijena(string $komanda): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('nije dozvoljena');

        $this->emituj($komanda);
    }

    public function test_obican_migrate_nije_dirnut(): void
    {
        $this->emituj('migrate');

        $this->assertTrue(true, 'migrate mora da prodje kroz zastitu.');
    }

    private function emituj(string $komanda): void
    {
        Event::dispatch(new CommandStarting($komanda, new ArrayInput([]), new NullOutput()));
    }
}
