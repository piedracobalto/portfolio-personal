<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeAdminInput
{
    /**
     * Campos que no se tocan: contraseñas, tokens y el método HTTP simulado.
     *
     * @var list<string>
     */
    private const EXCLUDED_FIELDS = ['password', '_token', '_method'];

    /**
     * Campos Markdown: se les quita solo basura binaria; el HTML crudo se
     * descarta al renderizar con Str::markdown(html_input: strip).
     *
     * @var list<string>
     */
    private const MARKDOWN_FIELDS = ['body', 'body_en'];

    public function handle(Request $request, Closure $next): Response
    {
        $request->query->replace($this->sanitize($request->query->all()));
        $request->request->replace($this->sanitize($request->request->all()));

        return $next($request);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function sanitize(array $input, bool $topLevel = true): array
    {
        foreach ($input as $key => $value) {
            if (is_array($value)) {
                $input[$key] = $this->sanitize($value, false);

                continue;
            }

            if (! is_string($value) || ($topLevel && in_array($key, self::EXCLUDED_FIELDS, true))) {
                continue;
            }

            $clean = $this->cleanString($value);

            if (! $topLevel || ! in_array($key, self::MARKDOWN_FIELDS, true)) {
                $clean = strip_tags($clean);
            }

            $input[$key] = $clean;
        }

        return $input;
    }

    private function cleanString(string $value): string
    {
        if (! mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';

        return trim($value);
    }
}
