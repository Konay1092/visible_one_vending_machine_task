<?php
namespace App\Controllers;

class SwaggerController
{
    public static function generateSpec()
    {
        // Serve the static OpenAPI spec
        header('Content-Type: application/json');
        readfile(__DIR__ . '/../../public/swagger-spec.json');
        exit;
    }

    public static function ui()
    {
        require __DIR__ . '/../Views/swagger/index.php';
    }
}
