# Controller Instructions for GitHub Copilot

When creating or modifying controllers in this PHP MVC framework:

## Template Structure
```php
<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\YourModel;
use App\Core\Validation\Validator;

class YourController extends BaseController
{
    // Controller methods here
}
```

## Standard Methods
- `index()` - List all items
- `create()` - Show creation form
- `store()` - Handle form submission
- `show(int $id)` - Display single item
- `edit(int $id)` - Show edit form
- `update(int $id)` - Handle edit submission
- `destroy(int $id)` - Delete item

## Required Patterns
- Always validate CSRF: `$this->validateCsrf()`
- Use validation: `Validator::make($_POST, $rules)`
- Handle both regular and AJAX requests
- Use `$this->render()` for HTML responses
- Use `$this->json()` for API responses
- Implement proper error handling

## Example Implementation
```php
public function store(): void
{
    $this->validateCsrf();
    
    $validator = Validator::make($_POST, [
        'name' => 'required|min:3|max:100',
        'email' => 'required|email|unique:users,email'
    ]);
    
    if (!$validator->validate()) {
        if ($this->isAjaxRequest()) {
            $this->json(['success' => false, 'errors' => $validator->getErrors()], 422);
        } else {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect('/create');
        }
        return;
    }
    
    try {
        $model = new YourModel();
        $id = $model->create($_POST);
        
        if ($this->isAjaxRequest()) {
            $this->json(['success' => true, 'id' => $id]);
        } else {
            $_SESSION['success'] = 'Item created successfully';
            $this->redirect('/items');
        }
    } catch (Exception $e) {
        if ($this->isAjaxRequest()) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        } else {
            $_SESSION['error'] = 'Failed to create item';
            $this->redirect('/create');
        }
    }
}
```
