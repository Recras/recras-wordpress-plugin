<?php
namespace Recras;

class ArrangementTest extends WordPressUnitTestCase
{
    function testShortcodeWithoutID(): void
    {
        $content = $this->createPostAndGetContent('[recras-package]');
        $this->assertEquals('Error: no ID set' . "\n", $content, 'Not setting ID should fail');
    }

    function testInvalidIDinShortcode(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=foobar]');
        $this->assertEquals('Error: ID is not a number' . "\n", $content, 'Non-numeric ID should fail');
    }

    function testShortcodeWithoutShow(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7]');
        $this->assertEquals('<span class="recras-title">Actieve Familiedag</span>' . "\n", $content, 'Not setting "show" option should default to title');
    }

    function testShortcodeWithInvalidShow(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=invalid]');
        $this->assertEquals('<span class="recras-title">Actieve Familiedag</span>' . "\n", $content, 'Invalid "show" option should default to title');
    }

    function testShortcodeShowTitle(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=title]');
        $this->assertEquals('<span class="recras-title">Actieve Familiedag</span>' . "\n", $content, 'Should show title');
    }

    function testShortcodeDescription(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=description]');
        $this->assertTrue(strpos($content, 'Uitgebreide omschrijving van dit arrangement') !== false, 'Should show description');
    }

    function testShortcodeDuration(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=duration]');
        $this->assertEquals('<span class="recras-duration">4:15</span>' . "\n", $content, 'Should show duration');
    }

    function testShortcodeDurationMultiday(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=5 show=duration]');
        $this->assertEquals('<span class="recras-duration">1:2:00</span>' . "\n", $content, 'Should show duration');
    }

    function testShortcodeImageTag(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=image_tag]');
        $this->assertStringContainsString('src="https://demo.recras.nl/api2/arrangementen/7/afbeelding"', $content, 'Should return image tag');
        $this->assertStringContainsString('alt="Actieve Familiedag">', $content, 'Should include alt attribute');
    }

    function testShortcodeImageUrl(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=image_url]');
        $this->assertStringContainsString('/api2/arrangementen/7/afbeelding', $content, 'Should return image URL');
    }

    function testShortcodeImageInTag(): void
    {
        $content = $this->createPostAndGetContent('<img src="[recras-package id=7 show=image_url]">');
        $this->assertEquals('<p><img decoding="async" src="/api2/arrangementen/7/afbeelding"></p>' . "\n", $content, 'Should return image URL');
    }

    function testShortcodeLocation(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=location]');
        $this->assertEquals('<span class="recras-location">No location specified</span>' . "\n", $content, 'Should show location');
    }

    function testShortcodeShowPersons(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=persons]');
        $this->assertEquals('<span class="recras-persons">10</span>' . "\n", $content, 'Should show number of persons');
    }

    function testShortcodeShowPrices(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=price_total_excl_vat]');
        $this->assertEquals('<span class="recras-price">€ 385.66</span>' . "\n", $content, 'Should show total price excl. vat');

        $content = $this->createPostAndGetContent('[recras-package id=7 show=price_total_incl_vat]');
        $this->assertEquals('<span class="recras-price">€ 415.00</span>' . "\n", $content, 'Should show total price incl. vat');

        $content = $this->createPostAndGetContent('[recras-package id=7 show=price_pp_excl_vat]');
        $this->assertEquals('<span class="recras-price">€ 38.57</span>' . "\n", $content, 'Should show price per person excl. vat');

        $content = $this->createPostAndGetContent('[recras-package id=7 show=price_pp_incl_vat]');
        $this->assertEquals('<span class="recras-price">€ 41.50</span>' . "\n", $content, 'Should show price per person incl. vat');
    }

    function testSingleDayProgramme(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=programme]');
        $this->assertNotFalse(strpos($content, '<table'), 'Should return an HTML table');
        $this->assertNotFalse(strpos($content, '<thead'), 'Should contain a table header');
        $this->assertEquals(0, substr_count($content, '<tr class="recras-new-day'), 'Should stay on one day');
    }

    function testProgrammeWithTimeOffset(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 starttime="14:00" show=programme]');
        $this->assertNotFalse(strpos($content, '<td>14:00<td>16:00'), 'Should move start and end times');
        $this->assertNotFalse(strpos($content, '<td>16:00<td>18:15'), 'Should move start and end times for all lines');
    }

    function testMultiDayProgramme(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=5 show=programme]');
        $this->assertEquals(2, substr_count($content, '<tr class="recras-new-day'), 'Should span two days');
    }

    function testShortcodeProgrammeWithoutHeader(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=7 show=programme showheader=false]');
        $this->assertNotFalse(strpos($content, '<table'), 'Should return an HTML table');
        $this->assertFalse(strpos($content, '<thead'), 'Should not contain a table header');
    }

    function testGetArrangements(): void
    {
        $plugin = new Arrangement();
        $arrangements = $plugin->getPackages('demo.recras.nl');
        $this->assertGreaterThan(0, count($arrangements), 'getArrangements should return a non-empty array');
    }

    function testGetOnlineArrangements(): void
    {
        $plugin = new Arrangement();
        $packages = $plugin->getPackages('demo.recras.nl', true, false);
        $this->assertTrue(is_array($packages));
        $packagesOnline = array_filter($packages, function($p) {
            return $p->mag_online;
        });
        $this->assertEquals($packages, $packagesOnline, 'All packages should be bookable online');
    }

    function testGetFormArrangementsInvalidForm(): void
    {
        // The API responds with an error object for a non-existing contact form
        $filter = function () {
            return [
                'headers' => [],
                'body' => json_encode(['error' => 404, 'message' => 'Contact form not found']),
                'response' => ['code' => 404, 'message' => 'Not Found'],
                'cookies' => [],
                'filename' => null,
            ];
        };
        add_filter('pre_http_request', $filter);
        $plugin = new Arrangement();
        try {
            $this->expectException(Exception\RecrasException::class);
            $this->expectExceptionMessage('Contact form not found');
            $plugin->getPackagesForContactForm('demo.recras.nl', 1337, false);
        } finally {
            remove_filter('pre_http_request', $filter);
        }
    }

    function testGetFormArrangements(): void
    {
        $plugin = new Arrangement();
        $arrangements = $plugin->getPackagesForContactForm('demo.recras.nl', 5, false);
        $this->assertGreaterThan(0, count($arrangements), 'Existing contact form should return a non-empty array');
    }

    function testChangeDecimal(): void
    {
        update_option('recras_decimal', ',');
        $content = $this->createPostAndGetContent('[recras-package id=7 show=price_total_excl_vat]');
        $this->assertEquals('<span class="recras-price">€ 385,66</span>' . "\n", $content, 'Should respect decimal setting');
        update_option('recras_decimal', '.');
    }

    function testChangeCurrency(): void
    {
        update_option('recras_currency', '¥');
        $content = $this->createPostAndGetContent('[recras-package id=7 show=price_total_excl_vat]');
        $this->assertEquals('<span class="recras-price">¥ 385.66</span>' . "\n", $content, 'Should respect currency setting');
        update_option('recras_currency', '€');
    }

    function testNonExistingPackage(): void
    {
        $content = $this->createPostAndGetContent('[recras-package id=9999]');
        $this->assertEquals('Error: Not found' . "\n", $content, 'API error for a non-existing package should be shown');
    }

    function testPackageNotOnWebsite(): void
    {
        // Recras responds with an empty object for a package that may not be presented on a website
        FakeRecrasApi::on('arrangementen/1337', new \stdClass());
        $content = $this->createPostAndGetContent('[recras-package id=1337]');
        $this->assertEquals('Error: Package 1337 does not exist or may not be presented on a website' . "\n", $content, 'Empty package should show an error');
    }
}
