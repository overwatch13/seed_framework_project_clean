<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Core\Database;
use App\Core\Events\EventDispatcher;
use App\Exceptions\NotFoundException;
use Exception;

/**
 * User Service
 * 
 * Handles user-related business logic.
 */
class UserService extends BaseService
{
    private User $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }
    
    /**
     * Create a new user
     */
    public function createUser(array $userData): array
    {
        return $this->transaction(function() use ($userData) {
            // Hash password if provided
            if (isset($userData['password'])) {
                $userData['password'] = password_hash($userData['password'], PASSWORD_DEFAULT);
            }
            
            $user = $this->userModel->create($userData);
            
            // Dispatch user created event
            $this->dispatch('user.created', ['user' => $user]);
            
            return $user;
        });
    }
    
    /**
     * Authenticate user
     */
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            return null;
        }
        
        if (!password_verify($password, $user['password'])) {
            // Dispatch failed login event
            $this->dispatch('user.login.failed', ['email' => $email]);
            return null;
        }
        
        // Dispatch successful login event
        $this->dispatch('user.login.success', ['user' => $user]);
        
        return $user;
    }
    
    /**
     * Update user profile
     */
    public function updateProfile(int $userId, array $data): array
    {
        return $this->transaction(function() use ($userId, $data) {
            // Remove password from regular update data
            unset($data['password']);
            
            $user = $this->userModel->update($userId, $data);
            
            // Dispatch user updated event
            $this->dispatch('user.updated', ['user' => $user]);
            
            return $user;
        });
    }
    
    /**
     * Change user password
     */
    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        return $this->transaction(function() use ($userId, $currentPassword, $newPassword) {
            $user = $this->userModel->find($userId);
            
            if (!$user || !password_verify($currentPassword, $user['password'])) {
                throw new Exception('Current password is incorrect');
            }
            
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $this->userModel->update($userId, ['password' => $hashedPassword]);
            
            // Dispatch password changed event
            $this->dispatch('user.password.changed', ['user_id' => $userId]);
            
            return true;
        });
    }
    
    /**
     * Get users with pagination and search
     */
    public function getUsers(int $page = 1, int $limit = 10, string $search = ''): array
    {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT id, name, email, created_at FROM users";
        $params = [];
        
        if ($search) {
            $sql .= " WHERE name LIKE :search OR email LIKE :search";
            $params['search'] = "%{$search}%";
        }
        
        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $params['limit'] = $limit;
        $params['offset'] = $offset;
        
        $users = Database::fetchAll($sql, $params);
        
        // Get total count for pagination
        $countSql = "SELECT COUNT(*) as total FROM users";
        $countParams = [];
        
        if ($search) {
            $countSql .= " WHERE name LIKE :search OR email LIKE :search";
            $countParams['search'] = "%{$search}%";
        }
        
        $totalResult = Database::fetchOne($countSql, $countParams);
        $total = $totalResult['total'] ?? 0;
        
        return [
            'data' => $users,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => (int) $total,
                'total_pages' => (int) ceil($total / $limit)
            ]
        ];
    }
    
    /**
     * Get user by ID
     */
    public function getUserById(int $userId): array
    {
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            throw new NotFoundException('User not found');
        }
        
        // Remove sensitive data
        unset($user['password']);
        
        return $user;
    }
    
    /**
     * Update user
     */
    public function updateUser(int $userId, array $data): array
    {
        return $this->transaction(function() use ($userId, $data) {
            $user = $this->userModel->find($userId);
            
            if (!$user) {
                throw new NotFoundException('User not found');
            }
            
            // Remove password from regular update data
            unset($data['password']);
            
            $this->userModel->update($userId, $data);
            $updatedUser = $this->userModel->find($userId);
            
            // Dispatch user updated event
            $this->dispatch('user.updated', ['user' => $updatedUser]);
            
            // Remove sensitive data
            unset($updatedUser['password']);
            
            return $updatedUser;
        });
    }
    
    /**
     * Delete user
     */
    public function deleteUser(int $userId): bool
    {
        return $this->transaction(function() use ($userId) {
            $user = $this->userModel->find($userId);
            
            if (!$user) {
                throw new NotFoundException('User not found');
            }
            
            $this->userModel->delete($userId);
            
            // Dispatch user deleted event
            $this->dispatch('user.deleted', ['user' => $user]);
            
            return true;
        });
    }

    /**
     * Get total users count
     */
    public function getTotalUsers(): int
    {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM users");
        return (int) $result['count'];
    }

    /**
     * Get active users count
     */
    public function getActiveUsersCount(): int
    {
        $result = Database::fetchOne("SELECT COUNT(*) as count FROM users WHERE email_verified_at IS NOT NULL");
        return (int) $result['count'];
    }

    /**
     * Get recent users
     */
    public function getRecentUsers(int $limit = 5): array
    {
        $sql = "SELECT id, name, email, created_at FROM users ORDER BY created_at DESC LIMIT :limit";
        return Database::fetchAll($sql, ['limit' => $limit]);
    }
}
