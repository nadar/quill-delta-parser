<?php
namespace nadar\quill\tests;

/**
 * A checklist and a bullet list after each other must be rendered as separate lists.
 */
class ListCheckMixedTest extends DeltaTestCase
{
    public $json = <<<'JSON'
[
    {"insert":"Bullet"},
    {"attributes":{"list":"bullet"},"insert":"\n"},
    {"insert":"Checked"},
    {"attributes":{"list":"checked"},"insert":"\n"},
    {"insert":"Unchecked"},
    {"attributes":{"list":"unchecked"},"insert":"\n"},
    {"insert":"Bullet again"},
    {"attributes":{"list":"bullet"},"insert":"\n"}
]
JSON;

    public $html = <<<'EOT'
<ul><li>Bullet</li></ul><ul class="list-unstyled"><li><input type="checkbox" disabled checked><label>Checked</label></li><li><input type="checkbox" disabled><label>Unchecked</label></li></ul><ul><li>Bullet again</li></ul>
EOT;
}
