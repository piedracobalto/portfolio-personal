<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait RendersMarkdown
{
    public function renderedBody(): string
    {
        return Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
