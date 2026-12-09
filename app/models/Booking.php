<?php
// Booking model: the main resource (full CRUD).

class Booking
{
    // All bookings of one user, with the tour name joined in.
    public static function forUser(int $userId): array
    {
        $stmt = db()->prepare(
            'SELECT b.*, t.name AS tour_name, t.city, t.price
             FROM bookings b
             JOIN tours t ON t.id = b.tour_id
             WHERE b.user_id = ?
             ORDER BY b.tour_date'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // One booking, but only if it belongs to this user.
    public static function findOwned(int $id, int $userId): ?array
    {
        $stmt = db()->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(int $userId, int $tourId, string $date, int $people, string $notes): int
    {
        $stmt = db()->prepare(
            'INSERT INTO bookings (user_id, tour_id, tour_date, people, notes)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $tourId, $date, $people, $notes]);
        return (int) db()->lastInsertId();
    }

    public static function update(int $id, int $userId, int $tourId, string $date, int $people, string $notes): void
    {
        $stmt = db()->prepare(
            'UPDATE bookings SET tour_id = ?, tour_date = ?, people = ?, notes = ?
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$tourId, $date, $people, $notes, $id, $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = db()->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }

    // Same validation rules on the server as in the browser (app.js).
    public static function validate(int $tourId, string $date, int $people): array
    {
        $errors = [];
        if (!Tour::find($tourId)) {
            $errors[] = 'Please choose a tour.';
        }
        if ($date === '' || !strtotime($date)) {
            $errors[] = 'Please choose a valid date.';
        } elseif ($date < date('Y-m-d')) {
            $errors[] = 'The date cannot be in the past.';
        }
        if ($people < 1 || $people > 10) {
            $errors[] = 'Number of people must be between 1 and 10.';
        }
        return $errors;
    }
}
