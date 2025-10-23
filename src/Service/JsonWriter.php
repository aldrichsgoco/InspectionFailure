<?php


namespace App\Service;

class JsonWriter
{
    /**
    * @param array<int, array<string,mixed>> $rows
    */
    public function write(string $path, array $rows): void
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0777, true) && !is_dir($dir)) {
                throw new \RuntimeException("Failed to create directory: {$dir}");
            }
        }

        $json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        if ($json === false) {
            throw new \RuntimeException('Failed to encode JSON.');
        }
        
        if (file_put_contents($path, $json) === false) {
            throw new \RuntimeException("Failed to write file: {$path}");
        }
    }
}