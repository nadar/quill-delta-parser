<?php

namespace nadar\quill\listener;

use nadar\quill\InlineListener;
use nadar\quill\Line;

/**
 * Process inline code elements
 *
 * @since 3.9.0
 */
class Code extends InlineListener
{
    /**
     * {@inheritDoc}
     */
    public function process(Line $line)
    {
        if ($line->getAttribute('code') && !$this->deferUnprocessedEmbed($line)) {
            $this->updateInput($line, '<code>'.$line->getInput().'</code>');
        }
    }
}
