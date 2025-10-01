<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quote>
 */
class QuoteFactory extends Factory
{
    private $quotes = [
        'Heb je Debugregels toegevoegd?',
        'Draait de server?',
        'Heb je de foutmelding gelezen?',
        'Snap je wat de foutmelding betekent?',
        'Wat is de inhoud van de variabele waarbij het fout gaat?',
        'Heb je de databaseserver aangezet?',
        'Heb je je code al hardop aan jezelf of iemand anders uitgelegd?',
        'Wat verwachtte je dat er zou gebeuren?',
        'Wat denk je dat het probleem is?',
        'Denk je dat hier het probleem ontstaat of gaat er eerder iets mis?',
        'Heb je de documentatie gelezen?',
        'Heb je op Google of Stackoverflow gezocht?',
        'Heb je de cache van de browser leeggemaakt (CTRL + SHIFT + R)',
        'Heb je ook het serverdeel van je applicatie online gezet?',
        'Kan het zijn dat je op de live-omgeving naar localhost verwijst?',
        'Heb je het .env-bestand aangemaakt en aangepast op de server?',
        'Is de database wel actief in deze omgeving?'
    ];
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => fake()->randomElement($this->quotes)
        ];
    }
}
