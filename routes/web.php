<?php
declare(strict_types=1);

use App\Core\Router;

/**
 * Web Routes
 * 
 * Define all application routes here.
 */

// Home routes
Router::get('/', 'HomeController@index');
Router::get('/about', 'HomeController@about');

// Setup route
Router::get('/setup', 'SetupController@index');
Router::post('/setup', 'SetupController@index');

// Authentication routes
Router::get('/login', 'AuthController@showLogin');
Router::post('/login', 'AuthController@login');
Router::post('/logout', 'AuthController@logout');
Router::get('/register', 'AuthController@showRegister');
Router::post('/register', 'AuthController@register');

// Dashboard routes (protected)
Router::get('/dashboard', 'DashboardController@index');
Router::get('/dashboard/profile', 'DashboardController@profile');
Router::post('/dashboard/profile', 'DashboardController@updateProfile');
Router::get('/dashboard/settings', 'DashboardController@settings');

// User routes (protected by auth middleware)
Router::get('/users', 'UserController@index');
Router::get('/users/{id}', 'UserController@show');
Router::post('/users', 'UserController@store');
Router::put('/users/{id}', 'UserController@update');
Router::delete('/users/{id}', 'UserController@destroy');

// Profile routes
Router::get('/profile', 'ProfileController@show');
Router::put('/profile', 'ProfileController@update');
Router::post('/profile/avatar', 'ProfileController@uploadAvatar');

// API routes (expect JSON responses)
Router::get('/api/users', 'Api\\UserController@index');
Router::get('/api/users/{id}', 'Api\\UserController@show');
Router::post('/api/users', 'Api\\UserController@store');
Router::put('/api/users/{id}', 'Api\\UserController@update');
Router::delete('/api/users/{id}', 'Api\\UserController@destroy');
