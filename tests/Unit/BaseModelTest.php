<?php
declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\BaseModel;
use App\Models\User;
use App\Models\Post;
use App\Models\Role;
use App\Models\UserProfile;
use App\Core\Database;
use Exception;

class BaseModelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Run migrations to create tables
        $this->runMigrations();
    }

    public function testModelCanBeInstantiated(): void
    {
        $user = new User();
        $this->assertInstanceOf(User::class, $user);
        $this->assertInstanceOf(BaseModel::class, $user);
    }

    public function testModelCanCreateRecord(): void
    {
        $user = new User();
        $data = [
            'email' => 'test@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'John',
            'last_name' => 'Doe'
        ];
        
        $userId = $user->create($data);
        
        $this->assertIsInt($userId);
        $this->assertGreaterThan(0, $userId);
    }

    public function testModelCanFindById(): void
    {
        // Create a user first
        $user = new User();
        $data = [
            'email' => 'find@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'Find',
            'last_name' => 'Me'
        ];
        
        $userId = $user->create($data);
        
        // Find the user
        $foundUser = $user->find($userId);
        
        $this->assertIsArray($foundUser);
        $this->assertEquals($userId, $foundUser['id']);
        $this->assertEquals('find@example.com', $foundUser['email']);
        $this->assertEquals('Find', $foundUser['first_name']);
    }

    public function testModelCanFindAll(): void
    {
        $user = new User();
        
        // Create multiple users
        for ($i = 1; $i <= 3; $i++) {
            $data = [
                'email' => "user{$i}@example.com",
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => "User{$i}",
                'last_name' => 'Test'
            ];
            $user->create($data);
        }
        
        $users = $user->all();
        
        $this->assertIsArray($users);
        $this->assertCount(3, $users);
        $this->assertArrayHasKey('email', $users[0]);
    }

    public function testModelCanWhereQuery(): void
    {
        $user = new User();
        
        // Create users with different first names
        $activeData = [
            'email' => 'active@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'Active',
            'last_name' => 'User'
        ];
        $user->create($activeData);
        
        $inactiveData = [
            'email' => 'inactive@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'Inactive',
            'last_name' => 'User'
        ];
        $user->create($inactiveData);
        
        // Query active users
        $activeUsers = $user->where('first_name', 'Active');
        
        $this->assertIsArray($activeUsers);
        $this->assertCount(1, $activeUsers);
        $this->assertEquals('Active', $activeUsers[0]['first_name']);
    }

    public function testModelCanUpdate(): void
    {
        $user = new User();
        
        // Create a user
        $data = [
            'email' => 'update@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'Original',
            'last_name' => 'Name'
        ];
        
        $userId = $user->create($data);
        
        // Update the user
        $updateData = ['first_name' => 'Updated'];
        $affectedRows = $user->update($userId, $updateData);
        
        $this->assertGreaterThan(0, $affectedRows);
        
        // Verify the update
        $updatedUser = $user->find($userId);
        $this->assertEquals('Updated', $updatedUser['first_name']);
        $this->assertEquals('update@example.com', $updatedUser['email']);
    }

    public function testModelCanDelete(): void
    {
        $user = new User();
        
        // Create a user
        $data = [
            'email' => 'delete@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'Delete',
            'last_name' => 'Me'
        ];
        
        $userId = $user->create($data);
        
        // Delete the user
        $affectedRows = $user->delete($userId);
        
        $this->assertGreaterThan(0, $affectedRows);
        
        // Verify user is deleted
        $deletedUser = $user->find($userId);
        $this->assertNull($deletedUser);
    }

    public function testModelCanFindByEmail(): void
    {
        $user = new User();
        
        // Create a user
        $data = [
            'email' => 'findemail@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'Email',
            'last_name' => 'User'
        ];
        
        $userId = $user->create($data);
        
        // Find by email using User-specific method
        $foundUser = $user->findByEmail('findemail@example.com');
        
        $this->assertIsArray($foundUser);
        $this->assertEquals('findemail@example.com', $foundUser['email']);
        $this->assertEquals('Email', $foundUser['first_name']);
    }

    public function testModelWhereFirst(): void
    {
        $user = new User();
        
        // Create multiple users with same last name
        for ($i = 1; $i <= 3; $i++) {
            $data = [
                'email' => "same{$i}@example.com",
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => "User{$i}",
                'last_name' => 'SameLast'
            ];
            $user->create($data);
        }
        
        // Get first user with that last name
        $firstUser = $user->whereFirst('last_name', 'SameLast');
        
        $this->assertIsArray($firstUser);
        $this->assertEquals('SameLast', $firstUser['last_name']);
        
        // Should be one of the created users
        $this->assertStringContainsString('same', $firstUser['email']);
    }

    public function testModelCanCountRecords(): void
    {
        $user = new User();
        
        // Create some users
        for ($i = 1; $i <= 5; $i++) {
            $data = [
                'email' => "count{$i}@example.com",
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => "Count{$i}",
                'last_name' => 'Test'
            ];
            $user->create($data);
        }
        
        $count = $user->count();
        $this->assertEquals(5, $count);
        
        // Count with condition
        $countWithCondition = $user->count('last_name = ?', ['Test']);
        $this->assertEquals(5, $countWithCondition);
    }
}
