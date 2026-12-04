<?php
namespace Recras;

/**
 * Data served by FakeRecrasApi, modelled after the Recras API responses
 */
class Fixtures
{
    public static function bookprocesses(): \stdClass
    {
        return (object) [
            '_embedded' => (object) [
                'bookprocess' => [
                    (object) [
                        'id' => 1,
                        'name' => 'Standaard boekproces',
                        '_extra' => (object) [
                            'first_widget_type' => 'package',
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function contactForm(int $id = 17): \stdClass
    {
        return (object) [
            'id' => $id,
            'naam' => 'Standaard formulier',
            'Velden' => [
                (object) [
                    'id' => 42,
                    'naam' => 'Voornaam',
                    'verplicht' => true,
                    'field_identifier' => 'contactpersoon.voornaam',
                    'soort_invoer' => 'contactpersoon.voornaam',
                ],
            ],
            'Arrangementen' => [
                (object) [
                    'id' => 7,
                    'arrangement' => 'Familiedag',
                ],
            ],
        ];
    }

    public static function package(): \stdClass
    {
        return (object) [
            'id' => 7,
            'weergavenaam' => 'Actieve Familiedag',
            'arrangement' => 'Familiedag',
            'uitgebreide_omschrijving' => 'Uitgebreide omschrijving van dit arrangement',
            'programma' => (object) [
                0 => (object) [
                    'begin' => 'PT0H0M0S',
                    'eind' => 'PT2H0M0S',
                    'omschrijving' => 'Eerste activiteit',
                ],
                2 => (object) [
                    'begin' => 'PT2H0M0S',
                    'eind' => 'PT4H15M0S',
                    'omschrijving' => 'Laatste activiteit',
                ],
            ],
            'regels' => [
                [
                    'begin' => '2026-12-04 12:00:00',
                    'eind' => '2026-12-04 14:00:00',
                    'beschrijving_templated' => 'Eerste activiteit',
                ],
                [
                    'begin' => '2026-12-04 14:00:00',
                    'eind' => '2026-12-04 16:15:00',
                    'beschrijving_templated' => 'Laatste activiteit',
                ],
            ],
            'image_filename' => '/api2/arrangementen/7/afbeelding',
            'aantal_personen' => 10,
            'mag_online' => true,
            'prijs_totaal_exc' => 385.6619366911,
            'prijs_totaal_inc' => 415,
            'prijs_pp_exc' => 38.56619366911,
            'prijs_pp_inc' => 41.5,
        ];
    }

    public static function packageMultiday(): \stdClass
    {
        return (object) [
            'id' => 5,
            'weergavenaam' => 'Meerdaags programma',
            'arrangement' => 'Meerdaags programma',
            'uitgebreide_omschrijving' => 'Uitgebreide omschrijving van dit arrangement',
            'programma' => [
                (object) [
                    'begin' => 'PT0H0M0S',
                    'eind' => 'PT2H0M0S',
                    'omschrijving' => 'Eerste activiteit',
                ],
                (object) [
                    'begin' => 'P1DT0H0M0S',
                    'eind' => 'P1DT2H0M0S',
                    'omschrijving' => 'Activiteit op dag 2',
                ],
            ],
            'regels' => [
                [
                    'begin' => '2026-12-04 12:00:00',
                    'eind' => '2026-12-04 14:00:00',
                    'beschrijving_templated' => 'Eerste activiteit',
                ],
                [
                    'begin' => '2026-12-05 12:00:00',
                    'eind' => '2026-12-05 14:00:00',
                    'beschrijving_templated' => 'Activiteit op dag 2',
                ],
            ],
            'image_filename' => '/api2/arrangementen/5/afbeelding',
            'aantal_personen' => 4,
            'mag_online' => true,
            'prijs_totaal_exc' => 75.471698113,
            'prijs_totaal_inc' => 80,
            'prijs_pp_exc' => 18.867924528,
            'prijs_pp_inc' => 20,
        ];
    }

    public static function products(): array
    {
        return [
            17 => (object) [
                'id' => 17,
                'weergavenaam' => 'Cola',
                'verkoop' => 2.5,
                'beschrijving_klant' => 'De echte cola',
                'uitgebreide_omschrijving' => '',
                'minimum_aantal' => 0,
                'duur' => null,
            ],
            42 => (object) [
                'id' => 42,
                'weergavenaam' => '2 uur klimmen',
                'verkoop' => 17.5,
                'beschrijving_klant' => 'Twee uur klimmen in ons bos',
                'uitgebreide_omschrijving' => 'Twee uur klimmen in ons klimbos, met de langste zipline van Nederland',
                'minimum_aantal' => 1,
                'duur' => 'PT2H00M00S',
            ],
        ];
    }

    public static function voucherTemplates(): array
    {
        return [
            (object) [
                'id' => 1,
                'name' => 'Kadobon voor 2 keer klimmen',
                'price' => 30,
                'expire_days' => 365,
                'expiration_date' => null,
                'contactform_id' => 1,
            ],
            (object) [
                'id' => 2,
                'name' => 'Kadobon zonder contactformulier',
                'price' => 10,
                'expire_days' => 365,
                'expiration_date' => null,
                'contactform_id' => null,
            ],
        ];
    }
}
