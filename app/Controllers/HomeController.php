<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Welcome to Your Application',
            'message' => 'Your PHP MVC framework is ready to use!',
            'features' => [
                'PHP 8.3+ Support',
                'MVC Architecture', 
                'Database Abstraction',
                'Migration System',
                'Bootstrap 5 UI',
                'Environment Configuration',
                'Routing System',
                'Session Management'
            ]
        ];
        
        $this->render('home/index', $data);
    }
    
    public function about()
    {
        $data = [
            'title' => 'About',
            'description' => 'This is a PHP MVC framework scaffold created to help you start new projects quickly.'
        ];
        
        $this->render('home/about', $data);
    }
}
