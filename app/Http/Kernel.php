protected $routeMiddleware = [
    // ... lainnya
    'role' => \App\Http\Middleware\CheckRole::class,
];