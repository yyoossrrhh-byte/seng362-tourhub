<?php
// BookingController: the CRUD pages for the main resource.

class BookingController
{
    // Read: list the logged-in user's bookings.
    public static function index(): void
    {
        $bookings = Booking::forUser(currentUserId());
        view('bookings/index', ['bookings' => $bookings]);
    }

    // Create: show the empty form, save a valid POST.
    public static function create(): void
    {
        self::form(null);
    }

    // Update: show the same form filled in, save a valid POST.
    public static function edit(): void
    {
        $booking = Booking::findOwned((int) ($_GET['id'] ?? 0), currentUserId());
        if (!$booking) {
            http_response_code(404);
            view('bookings/404');
            return;
        }
        self::form($booking);
    }

    private static function form(?array $booking): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tourId = (int) ($_POST['tour_id'] ?? 0);
            $date = trim($_POST['tour_date'] ?? '');
            $people = (int) ($_POST['people'] ?? 0);
            $notes = trim($_POST['notes'] ?? '');

            $errors = Booking::validate($tourId, $date, $people);

            if (!$errors) {
                if ($booking) {
                    Booking::update((int) $booking['id'], currentUserId(), $tourId, $date, $people, $notes);
                } else {
                    Booking::create(currentUserId(), $tourId, $date, $people, $notes);
                }
                header('Location: index.php?r=bookings&saved=1');
                exit;
            }
            // Keep what the user typed so the form does not come back empty.
            $booking = array_merge($booking ?? [], [
                'tour_id' => $tourId, 'tour_date' => $date,
                'people' => $people, 'notes' => $notes,
            ]);
        }
        view('bookings/form', [
            'booking' => $booking,
            'tours' => Tour::all(),
            'errors' => $errors,
        ]);
    }

    // Delete: POST only, and only the owner's row.
    public static function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Booking::delete((int) ($_POST['id'] ?? 0), currentUserId());
        }
        header('Location: index.php?r=bookings');
        exit;
    }
}
