<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Services\AuthService;
use App\Services\UserService;

/**
 * Dashboard Controller
 * 
 * Handles dashboard functionality for authenticated users
 */
class DashboardController extends BaseController
{
    private AuthService $authService;
    private UserService $userService;

    public function __construct()
    {
        parent::__construct();
        $this->authService = new AuthService();
        $this->userService = new UserService();
        $this->layout = 'dashboard'; // Use dashboard layout
        
        // Ensure user is authenticated
        if (!$this->authService->isAuthenticated()) {
            $this->redirect('/login');
        }
    }

    /**
     * Show dashboard home
     */
    public function index(): void
    {
        $user = $this->authService->userForView();
        
        // Get some dashboard statistics
        $stats = [
            'total_users' => $this->userService->getTotalUsers(),
            'active_users' => $this->userService->getActiveUsersCount(),
            'recent_users' => $this->userService->getRecentUsers(5)
        ];

        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
            'stats' => $stats,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    /**
     * Show user profile
     */
    public function profile(): void
    {
        $user = $this->authService->userForView();

        $this->render('dashboard/profile', [
            'title' => 'My Profile',
            'user' => $user,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(): void
    {
        $this->validateCsrf();
        
        $user = $this->authService->userForView();
        $data = [
            'name' => $this->getPost('name'),
            'email' => $this->getPost('email')
        ];

        // Validate data
        $errors = [];
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Valid email is required';
        }

        if (!empty($errors)) {
            $this->render('dashboard/profile', [
                'title' => 'My Profile',
                'user' => $user,
                'errors' => $errors,
                'old' => $data,
                'csrf_token' => $this->generateCsrfToken()
            ]);
            return;
        }

        try {
            $this->userService->updateUser($user['id'], $data);
            $this->redirect('/dashboard/profile?success=Profile updated successfully');
        } catch (\Exception $e) {
            $this->render('dashboard/profile', [
                'title' => 'My Profile',
                'user' => $user,
                'error' => $e->getMessage(),
                'old' => $data,
                'csrf_token' => $this->generateCsrfToken()
            ]);
        }
    }

    /**
     * Show system settings (admin only)
     */
    public function settings(): void
    {
        $user = $this->authService->userForView();
        
        // Simple admin check (you can make this more sophisticated)
        if ($user['email'] !== 'admin@example.com') {
            $this->redirect('/dashboard?error=Access denied');
        }

        $this->render('dashboard/settings', [
            'title' => 'System Settings',
            'user' => $user,
            'csrf_token' => $this->generateCsrfToken()
        ]);
    }
}
