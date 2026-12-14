<?php
namespace nadar\quill\tests;

/**
 * Text inserts which look like json must be rendered as text and not as embeds.
 */
class TextLooksLikeJsonTest extends DeltaTestCase
{
    public $json = <<<'JSON'
[
    {"insert":"{\"video\":\"https://example.com\"}\n{\"image\":\"https://example.com/image.png\"}\n[1]"},
    {"insert":"\n","attributes":{"list":"bullet"}}
]
JSON;

    public $html = <<<'EOT'
<p>{&quot;video&quot;:&quot;https://example.com&quot;}</p><p>{&quot;image&quot;:&quot;https://example.com/image.png&quot;}</p><ul><li>[1]</li></ul>
EOT;
}
