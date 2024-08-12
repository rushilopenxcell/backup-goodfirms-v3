<?php

namespace App\Logger\Supports;

use App\Logger\Contracts\FileWritable;

class TextLogFileWriter implements FileWritable
{
    private string $file_path;

    public function write($file_path, $data): void
    {
        $this->file_path = $file_path;

        foreach ($data['meta'] as $key => $value) {
            $this->writeLine($this->addSpace($key) . ": $value");
        }

        $this->writeLine("--------------------\n");

        foreach ($data['queries'] as $q) {
            foreach ($q as $key => $val) {
                if (is_array($val)) {
                    $this->writeLine($this->addSpace($key) . ": " . implode("|", $val));
                } else {
                    $this->writeLine($this->addSpace($key) . ": " . $val);
                }
            }

            $this->writeLine("");
        }
    }

    private function addSpace($key): string
    {
        return $key . str_repeat(' ', 12 - strlen($key));
    }

    private function writeLine($txt): void
    {
        file_put_contents($this->file_path, $txt . "\n", FILE_APPEND);
    }
}
