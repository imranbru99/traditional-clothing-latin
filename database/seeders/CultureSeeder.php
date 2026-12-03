<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A pollera and a huipil'],
            [
                'title' => 'A pollera and a huipil',
                'happened_on' => 'Worn by someone',
                'place' => 'Andes and Mesoamerica',
                'summary' => 'A pollera is a full skirt with a region. A huipil is a woven blouse with a community\'s pattern.',
                'practice' => 'Do not buy a sacred pattern as a beach dress.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A compadre'],
            [
                'title' => 'A compadre',
                'happened_on' => 'Godparent ties',
                'place' => 'Latin Catholic families',
                'summary' => 'Compadrazgo ties families beyond blood. A tree that only draws blood misses the room.',
                'practice' => 'Ask who counts as family before you draw the box.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A temazcal is a rite'],
            [
                'title' => 'A temazcal is a rite',
                'happened_on' => 'Not a spa voucher',
                'place' => 'Mesoamerican practice',
                'summary' => 'A sweat lodge has a guide and a community. A hotel steam room is not the same.',
                'practice' => 'This desk does not book a ceremony or give a treatment.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Muertos'],
            [
                'title' => 'Día de Muertos',
                'happened_on' => '1–2 November',
                'place' => 'Mexico',
                'summary' => 'Ofrendas at home and in the cemetery. 1 November is often for children, 2 November for adults. The mix is the family\'s.',
                'practice' => 'Marigold, water, salt, and the food the dead person liked. It is not Halloween.',
                'source' => 'Mexican public custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Inti Raymi'],
            [
                'title' => 'Inti Raymi',
                'happened_on' => '24 June',
                'place' => 'Cusco',
                'summary' => 'The sun festival reconstructed for the public at Sacsayhuamán. Andean communities keep their own solstice rites as well.',
                'practice' => 'The stage show is not every community\'s rite.',
                'source' => 'City of Cusco observance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Carnival'],
            [
                'title' => 'Carnival',
                'happened_on' => 'The days before Lent',
                'place' => 'Rio, Oruro, Port of Spain',
                'summary' => 'Samba school parades, the Diablada in Oruro, and steelband in Trinidad are three Carnivals.',
                'practice' => 'Buy the year\'s calendar from that city.',
                'source' => 'City carnival boards',
            ]
        );
    }
}
