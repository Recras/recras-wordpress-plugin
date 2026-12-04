<?php
namespace Recras;

class BookprocessTest extends WordPressUnitTestCase
{
    function testShortcodeWithoutID(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess]');
        $this->assertEquals('Error: no ID set' . "\n", $content, 'Not setting ID should fail');
    }

    function testInvalidIDinShortcode(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=foobar]');
        $this->assertEquals('Error: ID is not a number' . "\n", $content, 'Non-numeric ID should fail');
    }

    function testNonExistingBookprocess(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=9999]');
        $this->assertEquals('Error: book process does not exist' . "\n", $content, 'Non-existing book process should fail');
    }

    function testValidShortcode(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1]');
        $this->assertStringContainsString('class="bookprocess"', $content, 'Should render a book process element');
        $this->assertStringContainsString('data-id="1"', $content, 'Should contain the book process ID');
        $this->assertStringContainsString('data-url="https://demo.recras.nl"', $content, 'Should contain the Recras URL');
    }

    function testCustomInstance(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 recrasname=otherinstance]');
        $this->assertStringContainsString('data-url="https://otherinstance.recras.nl"', $content, 'Should use the instance from the shortcode');
    }

    function testGetProcesses(): void
    {
        $processes = Bookprocess::getProcesses('demo.recras.nl');
        $this->assertEquals([
            1 => (object) [
                'name' => 'Standaard boekproces',
                'firstWidget' => 'package',
            ],
        ], $processes);
    }

    function testInitialWidgetValue(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 initial_widget_value=7]');
        $this->assertStringContainsString('data-first-widget-value="7"', $content, 'Should pass the initial widget value');
        $this->assertStringNotContainsString('data-first-widget-quantity', $content, 'Should not set a quantity when not given');
    }

    function testVoucherQuantity(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 initial_widget_value=7 voucher_quantity=3]');
        $this->assertStringContainsString('data-first-widget-quantity="3"', $content, 'Should pass the voucher quantity');
    }

    function testVoucherQuantityWithoutInitialValueIsIgnored(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 voucher_quantity=3]');
        $this->assertStringNotContainsString('data-first-widget-quantity', $content, 'Quantity only applies together with an initial value');
    }

    function testHideFirstWidget(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 initial_widget_value=7 hide_first_widget=true]');
        $this->assertStringContainsString('<style>.bookprocess[data-id="1"] .has-initial-value { display: none; }</style>', $content, 'Should hide the first widget');
    }

    function testHideFirstWidgetFalse(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 initial_widget_value=7 hide_first_widget=false]');
        $this->assertStringNotContainsString('<style>', $content, 'Should not hide the first widget');
    }

    function testHideFirstWidgetWithoutInitialValueIsIgnored(): void
    {
        $content = $this->createPostAndGetContent('[recras-bookprocess id=1 hide_first_widget=true]');
        $this->assertStringNotContainsString('<style>', $content, 'Hiding only applies together with an initial value');
    }

    function testAttributesAreEscaped(): void
    {
        $output = Bookprocess::renderBookprocess([
            'id' => '1',
            'initial_widget_value' => '"><script>alert(1)</script>',
            'voucher_quantity' => '" onmouseover="alert(2)',
        ]);
        $this->assertStringNotContainsString('<script>', $output, 'Initial widget value should be escaped');
        $this->assertStringNotContainsString('" onmouseover=', $output, 'Voucher quantity should be escaped');
        $this->assertStringContainsString('data-first-widget-value="&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;"', $output);
    }
}
