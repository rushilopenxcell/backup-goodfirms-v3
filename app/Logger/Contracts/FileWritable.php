<?php

namespace App\Logger\Contracts;

interface FileWritable
{
    /**
     * @param string $file_path
     * @param array $data
     * @return void
     */
    public function write(string $file_path, array $data): void;
}
