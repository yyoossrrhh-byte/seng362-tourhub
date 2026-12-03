<?php
// TourHub - front controller.
// Every page comes through this file: index.php?r=<route>.

session_start();

require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/models/User.php';
require __DIR__ . '/../app/models/Tour.php';
require __DIR__ . '/../app/models/Booking.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/BookingController.php';

// Small helpers shared by controllers and views.
function view(string $name, array $data = []): void
{
    extract($data);
    ob_start();
    require __DIR__ . '/../app/views/' . $name . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../app/views/layout.php';
}

function currentUserId(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

$route = $_GET['r'] ?? 'home';

// Pages that need a logged-in user.
$private = ['bookings', 'bookings/new', 'bookings/edit', 'bookings/delete'];
if (in_array($route, $private, true) && !currentUserId()) {
    header('Location: index.php?r=login');
    exit;
}

switch ($route) {
    case 'home':
        // Public catalogue: anyone can browse the tours.
        view('tours/index', ['tours' => Tour::all()]);
        break;
    case 'register':
        AuthController::register();
        break;
    case 'login':
        AuthController::login();
        break;
    case 'logout':
        AuthController::logout();
        break;
    case 'bookings':
        BookingController::index();
        break;
    case 'bookings/new':
        BookingController::create();
        break;
    case 'bookings/edit':
        BookingController::edit();
        break;
    case 'bookings/delete':
        BookingController::delete();
        break;
    default:
        http_response_code(404);
        view('bookings/404');
}
