<?php
declare(strict_types=1);

namespace App\Commands;

/**
 * Make Controller Command
 * 
 * Generates a new controller class.
 */
class MakeControllerCommand extends Command
{
    protected string $name = 'make:controller';
    protected string $description = 'Create a new controller class';

    public function handle(array $args = []): int
    {
        $controllerName = $args[0] ?? $this->ask('Enter controller name (e.g., UserController)');
        
        if (empty($controllerName)) {
            $this->error('Controller name is required');
            return 1;
        }

        // Ensure Controller suffix
        if (!str_ends_with($controllerName, 'Controller')) {
            $controllerName .= 'Controller';
        }

        $controllerPath = __DIR__ . "/../Controllers/{$controllerName}.php";
        
        if (file_exists($controllerPath)) {
            $this->error("Controller {$controllerName} already exists");
            return 1;
        }

        $template = $this->getControllerTemplate($controllerName);
        
        if (file_put_contents($controllerPath, $template)) {
            $this->success("Controller {$controllerName} created successfully");
            $this->info("Location: app/Controllers/{$controllerName}.php");
            return 0;
        } else {
            $this->error("Failed to create controller {$controllerName}");
            return 1;
        }
    }

    private function getControllerTemplate(string $controllerName): string
    {
        $resourceName = str_replace('Controller', '', $controllerName);
        $resourceLower = strtolower($resourceName);
        
        return "<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;

/**
 * {$controllerName}
 * 
 * Handles {$resourceLower} related requests.
 */
class {$controllerName} extends BaseController
{
    /**
     * Display a listing of {$resourceLower}s
     */
    public function index(): void
    {
        // TODO: Implement index method
        \$data = [
            'title' => '{$resourceName} List',
            'items' => [] // Fetch from model
        ];
        
        \$this->render('{$resourceLower}/index', \$data);
    }

    /**
     * Show the form for creating a new {$resourceLower}
     */
    public function create(): void
    {
        // TODO: Implement create method
        \$data = [
            'title' => 'Create {$resourceName}'
        ];
        
        \$this->render('{$resourceLower}/create', \$data);
    }

    /**
     * Store a newly created {$resourceLower}
     */
    public function store(): void
    {
        // TODO: Implement store method
        // Validate input
        // Create new record
        // Redirect with success message
    }

    /**
     * Display the specified {$resourceLower}
     */
    public function show(int \$id): void
    {
        // TODO: Implement show method
        \$data = [
            'title' => '{$resourceName} Details',
            'item' => null // Fetch from model by ID
        ];
        
        \$this->render('{$resourceLower}/show', \$data);
    }

    /**
     * Show the form for editing the specified {$resourceLower}
     */
    public function edit(int \$id): void
    {
        // TODO: Implement edit method
        \$data = [
            'title' => 'Edit {$resourceName}',
            'item' => null // Fetch from model by ID
        ];
        
        \$this->render('{$resourceLower}/edit', \$data);
    }

    /**
     * Update the specified {$resourceLower}
     */
    public function update(int \$id): void
    {
        // TODO: Implement update method
        // Validate input
        // Update record
        // Redirect with success message
    }

    /**
     * Remove the specified {$resourceLower}
     */
    public function destroy(int \$id): void
    {
        // TODO: Implement destroy method
        // Delete record
        // Redirect with success message
    }
}
";
    }
}
