<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rotas públicas
$routes->get('/', 'UserController::criarUsuario');
$routes->match(['get', 'post'], 'registrar', 'UserController::criarUsuario');
$routes->match(['get', 'post'], 'login', 'UserController::login');

// Rotas que exigem login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('usuarios', 'Home::mostrarUsuario');
    $routes->match(['get', 'post'], 'editar_usuario/(:num)', 'UserController::editarUsuario/$1');
    // Exclusão só por POST (com token CSRF), nunca por um simples link
    $routes->post('usuario/deletar/(:num)', 'UserController::deletarUsuario/$1');
    $routes->get('usuario_deletado', 'UserController::usuarioDeletado');
    $routes->post('logout', 'UserController::logout');
});
