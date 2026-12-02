<?php
namespace Aptologia\Datos;

class Catalogo
{
    /** @return list<array<string,mixed>> */
    public static function todos(): array
    {
        $path = dirname(__DIR__) . '/data/catalogo.json';
        $raw = file_get_contents($path);
        if ($raw === false) {
            throw new \RuntimeException('No se pudo leer data/catalogo.json');
        }
        /** @var list<array<string,mixed>> $data */
        $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        return $data;
    }

    public static function pagina(string $slug): string
    {
        foreach (self::todos() as $row) {
            if (($row['slug'] ?? '') === $slug) {
                return (string) $row['url'];
            }
        }
        throw new \InvalidArgumentException('slug no encontrado: ' . $slug);
    }
}
