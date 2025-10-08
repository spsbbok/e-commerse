<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Get page parameter
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Route to appropriate controller
switch($page) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
    
    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
    
    case 'register':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;
    
    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    
    case 'products':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->index();
        break;
    
    case 'product-detail':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->detail();
        break;
    
    case 'my-products':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->myProducts();
        break;
    
    case 'add-product':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->create();
        break;
    
    case 'edit-product':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->edit();
        break;
    
    case 'delete-product':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->delete();
        break;
    
    case 'cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->index();
        break;
    
    case 'add-to-cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->add();
        break;
    
    case 'update-cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->update();
        break;
    
    case 'remove-from-cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->remove();
        break;
    
    case 'checkout':
        require_once __DIR__ . '/controllers/OrderController.php';
        $controller = new OrderController();
        $controller->checkout();
        break;
    
    case 'orders':
        require_once __DIR__ . '/controllers/OrderController.php';
        $controller = new OrderController();
        $controller->index();
        break;
    
    case 'order-detail':
        require_once __DIR__ . '/controllers/OrderController.php';
        $controller = new OrderController();
        $controller->detail();
        break;
    
    case 'cancel-order':
        require_once __DIR__ . '/controllers/OrderController.php';
        $controller = new OrderController();
        $controller->cancel();
        break;
    
    case 'profile':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->profile();
        break;
    
    case 'change-password':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->changePassword();
        break;

    case 'edit-profile':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->editProfile();
        break;
    
    default:
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
}
?>
