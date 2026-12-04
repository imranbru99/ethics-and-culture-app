<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The same moon, three new years'],
            [
                'title' => 'The same moon, three new years',
                'happened_on' => '17 February 2026',
                'place' => 'China, Korea, Vietnam',
                'summary' => 'Spring Festival, Seollal, and Tết can fall on the same moon and still be different meals, clothes, and greetings.',
                'practice' => 'Write three cards or write none.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice; Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Nowruz beside Lent'],
            [
                'title' => 'Nowruz beside Lent',
                'happened_on' => 'March 2026',
                'place' => 'Iran and Catholic Europe',
                'summary' => '21 March is Nowruz. Carnival and Lent are on another calendar. A global planner shows both and does not merge them.',
                'practice' => 'Two columns, two sources.',
                'source' => 'National and church calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hello is local'],
            [
                'title' => 'Hello is local',
                'happened_on' => 'One word, one language',
                'place' => 'A language exchange',
                'summary' => 'Ni hao, kia ora, salam, and hola do not make a person multilingual.',
                'practice' => 'Learn the reply as well as the greeting.',
                'source' => 'Everyday speech',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A story travels and changes'],
            [
                'title' => 'A story travels and changes',
                'happened_on' => 'For children',
                'place' => 'More than one coast',
                'summary' => 'Anansi in Ghana and Anansi in Jamaica. Cinderella-type tales in Europe and Asia. Say where this telling is from.',
                'practice' => 'Do not claim the oldest version.',
                'source' => 'Folktale scholarship, in brief',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A feast has a fast beside it'],
            [
                'title' => 'A feast has a fast beside it',
                'happened_on' => 'The same week',
                'place' => 'A global kitchen',
                'summary' => 'Eid follows a fast. Carnival precedes a fast. Diwali is not a fast. The calendar has to say which.',
                'practice' => 'Do not print one \'world feast\' menu.',
                'source' => 'Festival food',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'What the law requires'],
            [
                'title' => 'What the law requires',
                'happened_on' => 'The country of the wedding',
                'place' => 'Global',
                'summary' => 'A religious rite may not be the legal marriage. The civil paper is the state\'s.',
                'practice' => 'This app does not give legal advice. It stores what the couple says the day is.',
                'source' => 'Civil custom',
            ]
        );
    }
}
