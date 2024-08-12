<?php

namespace App\Logger\Supports;

use JsonException;
use App\Logger\Contracts\FileWritable;

class JsonLogFileWriter implements FileWritable
{
    /**
     * @throws JsonException
     */
    public function write(string $file_path, array $data): void
    {
        file_put_contents($file_path, json_encode($data, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
    }
}
