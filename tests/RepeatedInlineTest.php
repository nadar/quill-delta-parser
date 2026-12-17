<?php

namespace nadar\quill\tests;

/**
 * Consecutive inline elements which render to the identical html must all be kept, as the same word
 * or character can be formatted the same way multiple times in a row.
 */
class RepeatedInlineTest extends DeltaTestCase
{
    public $json = <<<'JSON'
    {"ops":[
        {"attributes":{"bold":true},"insert":"ha"},
        {"attributes":{"bold":true,"link":"https://nadar.io"},"insert":"ha"},
        {"attributes":{"bold":true,"link":"https://nadar.io"},"insert":"ha"},
        {"attributes":{"bold":true},"insert":"ha"},
        {"insert":"\n"}
    ]}
JSON;

    public $html = <<<'EOT'
<p>
<strong>ha</strong>
<a href="https://nadar.io" target="_blank"><strong>ha</strong><strong>ha</strong></a>
<strong>ha</strong>
</p>
EOT;
}
