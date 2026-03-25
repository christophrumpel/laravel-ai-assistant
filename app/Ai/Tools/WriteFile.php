<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\File;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class WriteFile implements Tool
{
    public function description(): Stringable|string
    {
        return 'Write content to a file in the project. Creates the file if it does not exist.';
    }

    public function handle(Request $request): Stringable|string
    {
        $path = base_path($request['path']);

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $request['content']);

        return "File written: {$request['path']}";
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'path' => $schema->string()->required(),
            'content' => $schema->string()->required(),
        ];
    }
}
