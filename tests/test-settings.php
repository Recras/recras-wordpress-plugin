<?php
namespace Recras;

class SettingsTest extends WordPressUnitTestCase
{
    private const ERROR_NO_INSTANCE_ADMIN = 'Error: you have not set your Recras domain yet';
    private const ERROR_NO_INSTANCE_USER = 'Error: your Recras domain has not been set yet, but you do not have the permission to set this. Please ask your site administrator to do this for you.';

    private $originalDomain;

    public function set_up(): void
    {
        parent::set_up();
        $this->originalDomain = get_option('recras_domain');
    }

    public function tear_down(): void
    {
        update_option('recras_domain', $this->originalDomain);
        wp_set_current_user(0);
        parent::tear_down();
    }

    function testRecrasnameOverridesSettings(): void
    {
        $this->assertEquals('foo.recras.nl', Settings::getInstance(['recrasname' => 'foo.recras.nl']), 'recrasname should override the global setting');
    }

    function testRecrasnameWithInvalidCharacters(): void
    {
        $this->assertEquals('', Settings::getInstance(['recrasname' => 'foo bar']), 'Spaces are not allowed');
        $this->assertEquals('', Settings::getInstance(['recrasname' => 'foo_bar']), 'Underscores are not allowed');
        $this->assertEquals('', Settings::getInstance(['recrasname' => 'evil.com/.recras.nl']), 'Slashes are not allowed');
    }

    function testRecrasnameWithInvalidRecrasDomain(): void
    {
        $this->assertEquals('', Settings::getInstance(['recrasname' => 'foo.recras.tk']), 'Only .nl and .com are valid');
    }

    function testRecrasnameWithOtherDomain(): void
    {
        $this->assertEquals('', Settings::getInstance(['recrasname' => 'foo.example.com']), 'Non-Recras domains are not allowed');
    }

    function testRecrasnameIsUsedForApiRequests(): void
    {
        $content = $this->createPostAndGetContent('[recras-product id=42 recrasname=foo]');
        $this->assertEquals('<span class="recras-title">2 uur klimmen</span>' . "\n", $content);
        $this->assertContains('https://foo.recras.nl/api2/producten', FakeRecrasApi::requests(), 'Data should be fetched from the instance in recrasname');
    }

    function testShortcodeWithoutInstanceForAdmin(): void
    {
        update_option('recras_domain', '');
        wp_set_current_user(self::factory()->user->create(['role' => 'administrator']));
        $content = $this->createPostAndGetContent('[recras-product id=42]');
        $this->assertEquals(self::ERROR_NO_INSTANCE_ADMIN . "\n", $content, 'Admins should be told to set the domain');
    }

    function testShortcodeWithoutInstanceForOtherUsers(): void
    {
        update_option('recras_domain', '');
        wp_set_current_user(self::factory()->user->create(['role' => 'editor']));
        $content = $this->createPostAndGetContent('[recras-product id=42]');
        $this->assertEquals(self::ERROR_NO_INSTANCE_USER . "\n", $content, 'Non-admins should be told to ask an admin');
    }
}
