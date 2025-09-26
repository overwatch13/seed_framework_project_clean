<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Core\Validation\Validator;

class ValidatorTest extends TestCase
{
    public function testValidationPasses(): void
    {
        $data = ['email' => 'test@example.com', 'name' => 'John Doe'];
        $rules = ['email' => 'required|email', 'name' => 'required'];
        
        $validator = new Validator($data, $rules);
        $this->assertTrue($validator->validate());
    }
    
    public function testValidationFails(): void
    {
        $data = ['email' => 'invalid-email', 'name' => ''];
        $rules = ['email' => 'required|email', 'name' => 'required'];
        
        $validator = new Validator($data, $rules);
        $this->assertFalse($validator->validate());
        $this->assertNotEmpty($validator->getErrors());
    }
}
