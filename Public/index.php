<?php
declare(strict_types=1);
/**
 * Front Controller
 * Main Application Entry
//  */
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_PATH', dirname(__DIR__));

// require_once BASE_PATH . '/vendor/autoload.php';

// var_dump(file_exists(BASE_PATH . '/app/Core/ErrorHandler.php'));
// var_dump(class_exists(\App\Core\ErrorHandler::class));

// exit;
require_once BASE_PATH . '/vendor/autoload.php';

use App\Error\ErrorHandler;
ErrorHandler::register();

// $page = $_GET['page'] ?? 'login';

// /*
// |--------------------------------------------------------------------------
// | STEP 5: AUTH GUARD (GLOBAL PROTECTION)
// |--------------------------------------------------------------------------
// */

// $publicPages = [
//     'login',
//     'login-submit',
//     'register',
//     'register-submit'
// ];

// // if user NOT logged in AND page is not public → redirect login
// if (!isset($_SESSION['user']) && !in_array($page, $publicPages)) {
//     header("Location: /library/MediaLibrary-MVC-/Public/index.php?page=login");
//     exit;
// }
/*
|--------------------------------------------------------------------------
| COMPOSER AUTOLOAD
|--------------------------------------------------------------------------
*/
require_once BASE_PATH . '/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| IMPORT CLASSES
|--------------------------------------------------------------------------
*/

use Dotenv\Dotenv;

use App\Core\Database;

use App\Repositories\CatalogRepository;
use App\Repositories\FormatRepository;
use App\Repositories\UserRepository;

use App\Services\CatalogService;
use App\Services\FormatService;
use App\Services\UserService;
use App\Validation\Validator;
use App\Controllers\Api\ApiUserController;


use App\Controllers\CatalogController;
use App\Controllers\DetailsController;
use App\Controllers\SuggestController;

use App\Controllers\Api\ApiCatalogController;
use App\Controllers\Api\ApiDetailsController;
use App\Controllers\Api\ApiSuggestController;

use App\Controllers\AuthController;

// $authController = new AuthController($userService);
// ErrorHandler::register();



/*
|--------------------------------------------------------------------------
| LOAD ENV
|--------------------------------------------------------------------------
*/

$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/

$db = Database::getConnection();

/*
|--------------------------------------------------------------------------
| REPOSITORIES
|--------------------------------------------------------------------------
*/

$catalogRepo = new CatalogRepository($db);
$formatRepo  = new FormatRepository($db);

/*
|--------------------------------------------------------------------------
| SERVICES
|--------------------------------------------------------------------------
*/

$catalogService = new CatalogService($catalogRepo);
$formatService  = new FormatService($formatRepo);


//     session_start();

// $page = $_GET['page'] ?? 'home';

// $publicPages = [
//     'login',
//     'login-submit',
//     'register',
//     'register-submit'
// ];

// if (!isset($_SESSION['user_id']) && !in_array($page, $publicPages)) {
//     header("Location: /?page=login");
//     exit;
// }
/*
|--------------------------------------------------------------------------
| ROUTING
|--------------------------------------------------------------------------
*/
// $authController = new AuthController($userService);

$userRepo = new UserRepository($db);
$userValidator = new Validator();
$userService = new UserService($userRepo, $userValidator);
$authController = new AuthController($userService);

$page = $_GET['page'] ?? 'login';
// $page = $_GET['page'] ?? 'home';
/*
|--------------------------------------------------------------------------
| AUTH GUARD
|--------------------------------------------------------------------------
*/

$publicPages = [
     'home',
    'login',
    'login-submit',
    'register',
    'register-submit',
    // 'login',
    // 'login-submit',
    // 'register',
    // 'register-submit',
    // API ROUTES
    'api-home',
    'api-catalog',
    'api-details',
    'api-suggest',
    'api-users',
    'api-users-update',
    'api-users-delete'
];

// if user NOT logged in
if (!isset($_SESSION['user_id']) && !in_array($page, $publicPages)) {

    header("Location: index.php?page=login");
    exit;
}


switch ($page) {

    /*
    |--------------------------------------------------------------------------
    | WEB ROUTES
    |--------------------------------------------------------------------------
    */

    case 'home':
        (new CatalogController($catalogService))->home();
        break;

    case 'catalog':
        (new CatalogController($catalogService))->index();
        break;

    case 'details':
        (new DetailsController($catalogService))->show();
        break;

    case 'suggest':
        (new SuggestController($formatService))->index();
        break;

    case 'login':
        $authController->showLogin();
        break;

    case 'login-submit':
        $authController->loginSubmit();
        break;

    case 'register':
        $authController->showRegister();
        break;

    case 'register-submit':
        $authController->registerSubmit();
        break;
    
    
    case 'logout':
    $authController->logout();
    break;
  
    /*
    |--------------------------------------------------------------------------
    | API ROUTES
    |--------------------------------------------------------------------------
    */

    case 'api-home':
        (new ApiCatalogController($catalogService))->home();
        break;

    case 'api-catalog':
        (new ApiCatalogController($catalogService))->index();
        break;

    case 'api-details':
        (new ApiDetailsController($catalogService))->show();
        break;

    case 'api-suggest':
        (new ApiSuggestController($formatService))->store();
        break;

        case 'api-users':
    (new ApiUserController($userService))->index();
    break;

    case 'api-users-update':

    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'User ID is required'
        ]);
        break;
    }

    (new ApiUserController($userService))->update((int) $_GET['id']);
    break;

    case 'api-users-delete':
    (new ApiUserController($userService))->delete((int) $_GET['id']);
    break;

    // case 'api-users-update':
    // (new ApiUserController($userService))->update($_GET['id']);
    // break;
    /*
    |--------------------------------------------------------------------------
    | DEFAULT
    |--------------------------------------------------------------------------
    */

//     default:
//         http_response_code(404);

//         echo "404 Page Not Found";
//         break;
default:

    http_response_code(404);

    echo '
    <div style="
        max-width:700px;
        margin:40px auto;
        padding:20px 25px;
        background:#fff;
        border-left:6px solid #e74c3c;
        border-radius:12px;
        box-shadow:0 8px 20px rgba(0,0,0,0.1);
        font-family:Segoe UI, Arial, sans-serif;
    ">

        <div style="
            display:flex;
            align-items:center;
            gap:15px;
        ">

            <div style="
                font-size:40px;
            ">
                ⚠️
            </div>

            <div>
                <h2 style="
                    margin:0;
                    color:#e74c3c;
                ">
                    404 - Page Not Found
                </h2>

                <p style="
                    margin:8px 0 0 0;
                    color:#555;
                    font-size:15px;
                ">
                    The page you are looking for does not exist, has been removed,
                    or the URL is incorrect.
                </p>
            </div>

        </div>

 <div style="margin-top:20px;">
            <a href="index.php?page=home"
               style="
                    display:inline-block;
                    background:#e74c3c;
                    color:white;
                    text-decoration:none;
                    padding:10px 18px;
                    border-radius:8px;
                    font-weight:bold;
               ">
                🏠 Back to Home
            </a>
        </div>
    </div>
    ';

    break;}

