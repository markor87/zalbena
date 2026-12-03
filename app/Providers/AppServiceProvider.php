<?php

namespace App\Providers;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Artisan komande koje brisu postojece tabele.
     *
     * Odbijaju se bez izuzetka - prema svakoj bazi, iz svakog okruzenja i bez
     * obzira na to ko ih je pozvao. Baza zalbena na 10.15.32.77 je radna baza
     * nad kojom rade i testovi, pa nema cilja prema kome bi ove komande bile
     * prihvatljive. Promena seme ide iskljucivo kroz 'migrate', koji dodaje
     * nove migracije i ne dira postojece tabele.
     */
    private const RAZORNE_KOMANDE = [
        'migrate:fresh',
        'migrate:refresh',
        'migrate:reset',
        'db:wipe',
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->ograniciRazorneKomande();
    }

    /**
     * Presretni razorne komande pre nego sto dodju do baze.
     *
     * CommandStarting se emituje pre izvrsavanja komande, pa izuzetak odavde
     * zaustavlja i poziv koji bi dosao iz test paketa.
     */
    private function ograniciRazorneKomande(): void
    {
        Event::listen(function (CommandStarting $event) {
            if (! in_array($event->command, self::RAZORNE_KOMANDE, true)) {
                return;
            }

            $veza = config('database.default');
            $host = (string) config("database.connections.{$veza}.host", '');
            $baza = (string) config("database.connections.{$veza}.database", '');

            throw new RuntimeException(
                "Komanda '{$event->command}' brise postojece tabele i nije dozvoljena ".
                "ni nad jednom bazom. Cilj je bio host '{$host}', baza '{$baza}'. ".
                'Zaustavljeno pre bilo kakve izmene baze. Za novu semu koristi migrate.'
            );
        });
    }
}
