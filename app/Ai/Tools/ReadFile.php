<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class ReadFile implements Tool
{
    public function description(): Stringable|string
    {
        return 'Read the contents of a file in the project.';
    }

    public function handle(Request $request): Stringable|string
    {
        $path = base_path($request['path']);

        if (! file_exists($path)) {
            return "File not found: {$request['path']}";
        }

        return file_get_contents($path);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'path' => $schema->string()->required(),
        ];
    }
}
