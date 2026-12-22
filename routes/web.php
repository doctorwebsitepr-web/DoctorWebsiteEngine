<?php
use App\Controllers\HomeController;
use App\Controllers\UserController;
use App\Controllers\ProductoController;
require_once BASE_PATH . 'app/controllers/HomeController.php';
require_once BASE_PATH . 'app/controllers/UserController.php';
require_once BASE_PATH . 'app/controllers/ProductoController.php';
$router->get('/', [HomeController::class, 'index']);

// Empieza User
$router->get('/user/formusercrear', [UserController::class, 'crearUserForm']);
$router->post('/user/formuserfuncioncrear', [UserController::class, 'crearUserPost']);

$router->get('/user/formuseriniciar', [UserController::class, 'iniciarUserForm']);
$router->post('/user/formuserfuncioniniciar', [UserController::class, 'iniciarUserPost']);

$router->get('/user/formuserverificar', [UserController::class, 'verificarUserForm']);
$router->post('/user/formuserfuncionverificar', [UserController::class, 'verificarUserPost']);

$router->get('/user/alluser', [UserController::class, 'allUser']);

$router->get('/user/perfiluser', [UserController::class, 'perfilUser']);
$router->post('/user/formperfiluseractualizar', [UserController::class, 'perfilUserPost']);

$router->get('/user/cerrarsesion', [UserController::class, 'cerrarSesion']);
// Termina User

// Empieza Producto
$router->get('/producto/allproducto', [ProductoController::class, 'allProducto']);
// Termina Producto
