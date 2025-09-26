<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Core\Events\EventDispatcher;
use App\Exceptions\AuthException;
use Exception;

/**
 * Authentication Service
 * 
 * Handles user authentication and session management.
 */
class AuthService extends BaseService
{
    private User $userModel;
    private const REMEMBER_TOKEN_LENGTH = 60;
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_DURATION = 900; // 15 minutes
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }
    
    /**
     * Attempt to authenticate user
     */
    public function attempt(string $email, string $password, bool $remember = false): array
    {
        // Check for rate limiting
        $this->checkRateLimit($email);
        
        $user = $this->userModel->findByEmailForAuth($email);
        
        if (!$user) {
            $this->recordFailedAttempt($email);
            throw new AuthException('Invalid credentials');
        }
        
        if (!password_verify($password, $user['password'])) {
            $this->recordFailedAttempt($email);
            throw new AuthException('Invalid credentials');
        }
        
        // Clear failed attempts on successful login
        $this->clearFailedAttempts($email);
        
        // Login user
        $this->login($user, $remember);
        
        return $user;
    }
    
    /**
     * Login user (set session)
     */
    public function login(array $user, bool $remember = false): void
    {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['login_time'] = time();
        
        if ($remember) {
            $this->setRememberToken($user['id']);
        }
        
        // Dispatch login event
        $this->dispatch('user.login', ['user' => $user]);
    }
    
    /**
     * Logout user
     */
    public function logout(): void
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        // Clear remember token if exists
        if ($userId) {
            $this->clearRememberToken((int) $userId);
        }
        
        // Destroy session
        session_destroy();
        session_start();
        session_regenerate_id(true);
        
        // Dispatch logout event
        if ($userId) {
            $this->dispatch('user.logout', ['user_id' => $userId]);
        }
    }
    
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Get current authenticated user
     */
    public function user(): ?array
    {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return $this->userModel->find((int) $_SESSION['user_id']);
    }

    /**
     * Get current user for views (without date casting)
     */
    public function userForView(): ?array
    {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return $this->userModel->findForView((int) $_SESSION['user_id']);
    }
    
    /**
     * Get current user ID
     */
    public function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }
    
    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail(string $email): void
    {
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            // Don't reveal if email exists, just return success
            return;
        }
        
        $token = $this->generatePasswordResetToken();
        $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 hour
        
        // Store reset token (you'll need to create a password_resets table)
        $this->storePasswordResetToken($email, $token, $expiresAt);
        
        // Dispatch password reset event for email sending
        $this->dispatch('user.password_reset_requested', [
            'user' => $user,
            'token' => $token
        ]);
    }
    
    /**
     * Reset password with token
     */
    public function resetPassword(string $token, string $newPassword): bool
    {
        $resetData = $this->getPasswordResetData($token);
        
        if (!$resetData || $resetData['expires_at'] < date('Y-m-d H:i:s')) {
            throw new AuthException('Invalid or expired reset token');
        }
        
        $user = $this->userModel->findByEmail($resetData['email']);
        if (!$user) {
            throw new AuthException('User not found');
        }
        
        return $this->transaction(function() use ($user, $newPassword, $token) {
            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $this->userModel->update($user['id'], ['password' => $hashedPassword]);
            
            // Delete reset token
            $this->deletePasswordResetToken($token);
            
            // Dispatch password changed event
            $this->dispatch('user.password_reset_completed', ['user' => $user]);
            
            return true;
        });
    }
    
    /**
     * Check rate limiting for login attempts
     */
    private function checkRateLimit(string $email): void
    {
        $attempts = $this->getFailedAttempts($email);
        
        if ($attempts >= self::MAX_LOGIN_ATTEMPTS) {
            $lastAttempt = $this->getLastFailedAttempt($email);
            if ($lastAttempt && (time() - $lastAttempt) < self::LOCKOUT_DURATION) {
                throw new AuthException('Too many failed attempts. Please try again later.');
            }
        }
    }
    
    /**
     * Record failed login attempt
     */
    private function recordFailedAttempt(string $email): void
    {
        $key = 'login_attempts_' . md5($email);
        $attempts = (int) ($_SESSION[$key] ?? 0);
        $_SESSION[$key] = $attempts + 1;
        $_SESSION[$key . '_last'] = time();
    }
    
    /**
     * Get failed attempts count
     */
    private function getFailedAttempts(string $email): int
    {
        $key = 'login_attempts_' . md5($email);
        return (int) ($_SESSION[$key] ?? 0);
    }
    
    /**
     * Get last failed attempt timestamp
     */
    private function getLastFailedAttempt(string $email): ?int
    {
        $key = 'login_attempts_' . md5($email) . '_last';
        return $_SESSION[$key] ?? null;
    }
    
    /**
     * Clear failed attempts
     */
    private function clearFailedAttempts(string $email): void
    {
        $key = 'login_attempts_' . md5($email);
        unset($_SESSION[$key]);
        unset($_SESSION[$key . '_last']);
    }
    
    /**
     * Set remember token
     */
    private function setRememberToken(int $userId): void
    {
        $token = bin2hex(random_bytes(self::REMEMBER_TOKEN_LENGTH));
        $hashedToken = hash('sha256', $token);
        
        // Store in database (you'll need to add remember_token column to users table)
        $this->userModel->update($userId, ['remember_token' => $hashedToken]);
        
        // Set cookie for 30 days
        setcookie('remember_token', $token, time() + (86400 * 30), '/', '', true, true);
    }
    
    /**
     * Clear remember token
     */
    private function clearRememberToken(int $userId): void
    {
        $this->userModel->update($userId, ['remember_token' => null]);
        setcookie('remember_token', '', time() - 3600, '/', '', true, true);
    }
    
    /**
     * Generate password reset token
     */
    private function generatePasswordResetToken(): string
    {
        return bin2hex(random_bytes(32));
    }
    
    /**
     * Store password reset token (implement based on your password_resets table)
     */
    private function storePasswordResetToken(string $email, string $token, string $expiresAt): void
    {
        // This would interact with a password_resets table
        // For now, we'll store in session as a temporary solution
        $_SESSION['password_reset_tokens'][$token] = [
            'email' => $email,
            'expires_at' => $expiresAt
        ];
    }
    
    /**
     * Get password reset data
     */
    private function getPasswordResetData(string $token): ?array
    {
        return $_SESSION['password_reset_tokens'][$token] ?? null;
    }
    
    /**
     * Delete password reset token
     */
    private function deletePasswordResetToken(string $token): void
    {
        unset($_SESSION['password_reset_tokens'][$token]);
    }
}
