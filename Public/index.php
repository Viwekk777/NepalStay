<?php

declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once __DIR__ . '/../vendor/autoload.php';
use App\Container;
use App\Controllers\BookingController;
use App\Controllers\AdminController;
use App\Controllers\Router;
use App\Controllers\HomeController;
use App\Controllers\RoomController;
use App\Controllers\SeoController;
use App\Controllers\UserController;
use App\Controllers\PasswordResetController;
use App\Exceptions\RoomNotFoundException;
use App\Exceptions\RouteNotFoundException;
use App\Models\DB;
use App\Models\Booking;
use App\Models\User;
use App\Models\Rooms;
use App\Services\Mailer;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$container = new Container();

$container->set(DB::class, fn() => new DB
(
     dsn: "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
    username: $_ENV['DB_USER'],
    password: $_ENV['DB_PASS']

));

$container->set(PDO::class, fn(Container $c) => $c->get(DB::class)->getConnection());
$container->set(User::class, fn(Container $c) => new User($c->get(PDO::class)));
$container->set(Booking::class, fn(Container $c) => new Booking($c->get(DB::class)));
$container->set(Mailer::class, fn() => new Mailer());




$router = new Router($container);

$router->registerRoutes('GET','/',[HomeController::class,'home']);
$router->registerRoutes('GET','/rooms',[RoomController::class, 'rooms']);
$router->registerRoutes('POST','/rooms',[RoomController::class,'rooms']);
$router->registerRoutes('GET', '/room', [RoomController::class, 'getRoom']);
$router->registerRoutes('GET','/about', [HomeController::class,'about']);
$router->registerRoutes('GET','/book', [BookingController::class,'book']);
$router->registerRoutes('GET','/booking', [BookingController::class,'book']);
$router->registerRoutes('POST','/booking', [BookingController::class,'booked']);
$router->registerRoutes('POST','/availability',[BookingController::class, 'checkAvailability']);
$router->registerRoutes('GET','/register', [UserController::class, 'register']);
$router->registerRoutes('POST','/register', [UserController::class, 'register']);
$router->registerRoutes('GET','/login', [UserController::class, 'login']);
$router->registerRoutes('POST','/login', [UserController::class, 'login']);
$router->registerRoutes('GET', '/forgot-password', [PasswordResetController::class, 'forgot']);
$router->registerRoutes('POST', '/forgot-password', [PasswordResetController::class, 'forgot']);
$router->registerRoutes('GET', '/reset-password', [PasswordResetController::class, 'reset']);
$router->registerRoutes('POST', '/reset-password', [PasswordResetController::class, 'reset']);
// Logout should be a POST route to avoid accidental logouts via links
$router->registerRoutes('POST','/logout', [UserController::class, 'logout']);
$router->registerRoutes('GET','/logout', [UserController::class, 'logout']);

$router->registerRoutes('GET','/profile', [UserController::class, 'profile']);
$router->registerRoutes('GET','/my-bookings', [UserController::class, 'myBookings']);
$router->registerRoutes('GET','/edit-profile', [UserController::class, 'editProfile']);
$router->registerRoutes('POST','/edit-profile', [UserController::class, 'editProfile']);
$router->registerRoutes('GET','/verify-email-change', [UserController::class, 'verifyEmailChange']);
$router->registerRoutes('POST','/verify-email-change', [UserController::class, 'verifyEmailChange']);
$router->registerRoutes('GET','/verify', [UserController::class, 'verifyUser']);
$router->registerRoutes('POST','/verify', [UserController::class, 'verifyUser']);
$router->registerRoutes('GET','/admin/dashboard', [AdminController::class, 'dashboard']);
$router->registerRoutes('GET','/contact', [HomeController::class, 'contact']);
$router->registerRoutes('GET','/sitemap.xml', [SeoController::class, 'sitemap']);



$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$method = $_SERVER['REQUEST_METHOD'];

$nonIndexablePaths = [
    '/book',
    '/booking',
    '/availability',
    '/register',
    '/login',
    '/forgot-password',
    '/reset-password',
    '/logout',
    '/profile',
    '/my-bookings',
    '/edit-profile',
    '/verify-email-change',
    '/verify',
    '/admin/dashboard',
];
if (in_array($uri, $nonIndexablePaths, true)) {
    header('X-Robots-Tag: noindex, nofollow');
}

try {
    // A password change invalidates every existing authenticated session on its next request.
    if (isset($_SESSION['user_id'])) {
        $sessionUser = $container->get(User::class)->findById((int) $_SESSION['user_id']);
        $fingerprint = $sessionUser ? hash('sha256', (string) $sessionUser['password_hash']) : '';
        if (!$sessionUser || !hash_equals($fingerprint, (string) ($_SESSION['auth_password_fingerprint'] ?? ''))) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
    }

    $router->resolve($method, $uri);
} catch (RouteNotFoundException|RoomNotFoundException|InvalidArgumentException) {
    http_response_code(404);
    header('X-Robots-Tag: noindex, nofollow');
    require __DIR__ . '/../Views/404.php';
} catch (Throwable $exception) {
    error_log('NepalStay application: ' . $exception->getMessage());
    http_response_code(500);
    header('X-Robots-Tag: noindex, nofollow');
    require __DIR__ . '/../Views/500.php';
}
