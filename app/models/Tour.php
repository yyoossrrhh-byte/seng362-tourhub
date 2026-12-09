<?php
// Tour model: read-only catalogue of local tours.

class Tour
{
    public static function all(): array
    {
        return db()->query('SELECT * FROM tours ORDER BY city, name')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM tours WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
