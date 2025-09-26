<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Http\Response;
use App\Core\Http\Request;
use App\Services\UserService;
use App\Exceptions\ValidationException;
use App\Exceptions\NotFoundException;

/**
 * User API Controller
 * 
 * Handles API requests for user management.
 */
class UserController extends BaseApiController
{
    private UserService $userService;
    
    public function __construct()
    {
        parent::__construct();
        $this->userService = new UserService();
    }
    
    /**
     * Get all users
     * GET /api/users
     */
    public function index(): void
    {
        try {
            $this->requireAuth();
            
            $request = new Request();
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 10);
            $search = $request->get('search', '');
            
            $users = $this->userService->getUsers($page, $limit, $search);
            
            Response::success($users);
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
    
    /**
     * Get single user
     * GET /api/users/{id}
     */
    public function show(): void
    {
        try {
            $this->requireAuth();
            
            $userId = (int) ($_GET['id'] ?? 0);
            if (!$userId) {
                throw new NotFoundException('User not found');
            }
            
            $user = $this->userService->getUserById($userId);
            
            Response::success($user);
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
    
    /**
     * Create new user
     * POST /api/users
     */
    public function store(): void
    {
        try {
            $this->requireAuth();
            
            $request = new Request();
            $data = $request->get();
            
            $this->validate($data, [
                'name' => 'required|min:2|max:50',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:8'
            ]);
            
            $user = $this->userService->createUser($data);
            
            Response::success($user, 'User created successfully', 201);
        } catch (ValidationException $e) {
            Response::validationError($e->getErrors());
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
    
    /**
     * Update user
     * PUT /api/users/{id}
     */
    public function update(): void
    {
        try {
            $this->requireAuth();
            
            $userId = (int) ($_GET['id'] ?? 0);
            if (!$userId) {
                throw new NotFoundException('User not found');
            }
            
            $request = new Request();
            $data = $request->get();
            
            $this->validate($data, [
                'name' => 'required|min:2|max:50',
                'email' => 'required|email'
            ]);
            
            $user = $this->userService->updateUser($userId, $data);
            
            Response::success($user, 'User updated successfully');
        } catch (ValidationException $e) {
            Response::validationError($e->getErrors());
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
    
    /**
     * Delete user
     * DELETE /api/users/{id}
     */
    public function destroy(): void
    {
        try {
            $this->requireAuth();
            
            $userId = (int) ($_GET['id'] ?? 0);
            if (!$userId) {
                throw new NotFoundException('User not found');
            }
            
            // Prevent deleting own account
            if ($userId === $this->getUserId()) {
                Response::error('Cannot delete your own account', 400);
            }
            
            $this->userService->deleteUser($userId);
            
            Response::success(null, 'User deleted successfully');
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
}
