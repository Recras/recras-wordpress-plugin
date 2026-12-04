<?php
namespace Recras;

class WordPressUnitTestCase extends \WP_UnitTestCase
{
    public function set_up(): void
    {
        parent::set_up();
        FakeRecrasApi::install();
        FakeRecrasApi::reset();
    }

    public function createPostAndGetContent(string $content): string
    {
        $post = $this->factory->post->create_and_get([
            'post_content' => $content,
        ]);
        return apply_filters('the_content', $post->post_content);
    }
}
