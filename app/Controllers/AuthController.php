<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\UserService;
use App\Services\AuthService;
use App\Core\Validation\Validator;
use App\Exceptions\ValidationException;
use App\Exceptions\AuthException;

/**
 * Authentication Controller
 * 
 * Handles user authentication (login, register, logout).
 */
class AuthController extends BaseController
{
    private UserService $userService;
    private AuthService $authService;
    
    public function __construct()
    {
        parent::__construct();
        $this->userService = new UserService();
        $this->authService = new AuthService();
    }
    
    /**
     * Show login form
     */
    public function showLogin(): void
    {
        if ($this->authService->isAuthenticated()) {
            Response::redirect('/dashboard');
        }
        
        $data = [
            'csrf_token' => $this->generateCsrfToken(),
            'title' => 'Login'
        ];
        
        $this->render('auth/login', $data);
    }
    
    /**
     * Handle login request
     */
    public function login(): void
    {
        $this->validateCsrf();
        
        $request = new Request();
        
        try {
            // Validate input
            $validator = new Validator($request->get(), [
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);
            
            if (!$validator->validate()) {
                throw new ValidationException($validator->getErrors());
            }
            
            // Attempt authentication
            $user = $this->authService->attempt(
                $request->get('email'),
                $request->get('password'),
                (bool) $request->get('remember', false)
            );
            
            if ($request->wantsJson()) {
                Response::success([
                    'user' => $this->sanitizeUser($user),
                    'redirect' => '/dashboard'
                ], 'Login successful');
            } else {
                Response::redirect('/dashboard');
            }
            
        } catch (ValidationException $e) {
            if ($request->wantsJson()) {
                Response::validationError($e->getErrors());
            } else {
                $this->setData('errors', $e->getErrors());
                $this->setData('old', $request->except(['password']));
                $this->render('auth/login');
            }
        } catch (AuthException $e) {
            if ($request->wantsJson()) {
                Response::error($e->getMessage(), 401);
            } else {
                $this->setData('error', $e->getMessage());
                $this->setData('old', $request->except(['password']));
                $this->render('auth/login');
            }
        }
    }
    
    /**
     * Show registration form
     */
    public function showRegister(): void
    {
        if ($this->authService->isAuthenticated()) {
            Response::redirect('/dashboard');
        }
        
        $this->render('auth/register', [
            'csrf_token' => $this->generateCsrfToken(),
            'title' => 'Register'
        ]);
    }
    
    /**
     * Handle registration request
     */
    public function register(): void
    {
        $this->validateCsrf();
        
        $request = new Request();
        
        try {
            // Validate input
            $validator = new Validator($request->get(), [
                'name' => 'required|min:2|max:50',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:8|confirmed',
                'password_confirmation' => 'required'
            ]);
            
            if (!$validator->validate()) {
                throw new ValidationException($validator->getErrors());
            }
            
            // Create user
            $user = $this->userService->createUser($request->only([
                'name', 'email', 'password'
            ]));
            
            // Auto-login after registration
            $this->authService->login($user);
            
            if ($request->wantsJson()) {
                Response::success([
                    'user' => $this->sanitizeUser($user),
                    'redirect' => '/dashboard'
                ], 'Registration successful', 201);
            } else {
                Response::redirect('/dashboard');
            }
            
        } catch (ValidationException $e) {
            if ($request->wantsJson()) {
                Response::validationError($e->getErrors());
            } else {
                $this->setData('errors', $e->getErrors());
                $this->setData('old', $request->except(['password', 'password_confirmation']));
                $this->render('auth/register');
            }
        }
    }
    
    /**
     * Handle logout request
     */
    public function logout(): void
    {
        $this->validateCsrf();
        
        $this->authService->logout();
        
        $request = new Request();
        if ($request->wantsJson()) {
            Response::success(null, 'Logged out successfully');
        } else {
            Response::redirect('/');
        }
    }
    
    /**
     * Show forgot password form
     */
    public function showForgotPassword(): void
    {
        $this->render('auth/forgot-password', [
            'csrf_token' => $this->generateCsrfToken(),
            'title' => 'Forgot Password'
        ]);
    }
    
    /**
     * Handle forgot password request
     */
    public function forgotPassword(): void
    {
        $this->validateCsrf();
        
        $request = new Request();
        
        try {
            $validator = new Validator($request->get(), [
                'email' => 'required|email'
            ]);
            
            if (!$validator->validate()) {
                throw new ValidationException($validator->getErrors());
            }
            
            $this->authService->sendPasswordResetEmail($request->get('email'));
            
            if ($request->wantsJson()) {
                Response::success(null, 'Password reset email sent');
            } else {
                $this->setData('success', 'Password reset email sent');
                $this->render('auth/forgot-password');
            }
            
        } catch (ValidationException $e) {
            if ($request->wantsJson()) {
                Response::validationError($e->getErrors());
            } else {
                $this->setData('errors', $e->getErrors());
                $this->render('auth/forgot-password');
            }
        }
    }
    
    /**
     * Remove sensitive data from user array
     */
    private function sanitizeUser(array $user): array
    {
        unset($user['password']);
        return $user;
    }
}
