<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use ReflectionClass;

class GenerateApiDocsCommand extends Command
{
    protected $signature = 'docs:api {controller}';
    protected $description = 'Generate full Markdown API docs from a Resource Controller';

    public function handle(): int
    {
        // Get controller argument
        $input = $this->argument('controller');
        $controller = str_replace(['/', '\\'], '\\', $input); // Support subfolders
        $class = "App\\Http\\Controllers\\{$controller}";

        if (!class_exists($class)) {
            $this->error("Controller not found: {$class}");
            return Command::FAILURE;
        }

        $ref = new ReflectionClass($class);

        // Resource methods
        $methods = [
            'index'   => 'GET',
            'store'   => 'POST',
            'show'    => 'GET',
            'update'  => 'PUT/PATCH',
            'destroy' => 'DELETE',
        ];

        $baseName = class_basename($class);
        $resource = Str::kebab(str_replace('Controller', '', $baseName));

        $md = [];
        $md[] = "# {$baseName} API Documentation\n";
        $md[] = "**Controller:** `{$class}`\n";
        $md[] = "**Base URL:** `/api/{$resource}`\n";
        $md[] = "**Authentication:** Bearer Token required for all endpoints\n";
        $md[] = "---\n\n";

        // Endpoint summary table
        $md[] = "## Endpoint Summary\n";
        $md[] = "| Method | Endpoint | Description |";
        $md[] = "|--------|---------|------------|";
        foreach ($methods as $method => $http) {
            if ($ref->hasMethod($method)) {
                $endpoint = in_array($method, ['index', 'store'])
                    ? "/api/{$resource}"
                    : "/api/{$resource}/{id}";
                $md[] = "| `{$http}` | `{$endpoint}` | {$method} {$baseName} |";
            }
        }
        $md[] = "\n---\n";

        // Generate each method details
        foreach ($methods as $method => $http) {
            if (!$ref->hasMethod($method)) {
                continue;
            }

            $endpoint = in_array($method, ['index', 'store'])
                ? "/api/{$resource}"
                : "/api/{$resource}/{id}";

            $md[] = "## {$method}\n";
            $md[] = "**HTTP Method:** `{$http}`\n";
            $md[] = "**Endpoint:** `{$endpoint}`\n";

            // Request Parameters
            $md[] = "**Request Parameters:**\n";
            $md[] = "| Field | Type | Required | Description |";
            $md[] = "|-------|------|---------|-------------|";

            if (in_array($method, ['store', 'update'])) {
                // Placeholder fields
                $md[] = "| name | string | yes | User name |";
                $md[] = "| email | string | yes | User email |";
                $md[] = "| password | string | yes | User password |";
            } else {
                $md[] = "| - | - | - | No parameters |";
            }

            // Request Example (curl)
            $md[] = "\n**Request Example:**\n";
            $md[] = "```bash";
            if (in_array($method, ['store', 'update'])) {
                $md[] = "curl --location --request {$http} '{$endpoint}' \\";
                $md[] = "--header 'Authorization: Bearer {token}' \\";
                $md[] = "--header 'Content-Type: application/json' \\";
                $md[] = "--data-raw '{";
                $md[] = '  "name": "John Doe",';
                $md[] = '  "email": "john@example.com",';
                $md[] = '  "password": "secret"';
                $md[] = "}'";
            } else {
                $md[] = "curl --location --request {$http} '{$endpoint}' \\";
                $md[] = "--header 'Authorization: Bearer {token}'";
            }
            $md[] = "```\n";

            // Response Example
            $md[] = "**Response Example:**\n";
            $md[] = "```json";

            $exampleResponse = match ($method) {
                'index', 'show' => json_encode(['status' => 'success', 'data' => ['id' => 1, 'name' => 'John Doe']], JSON_PRETTY_PRINT),
                'store', 'update' => json_encode(['status' => 'success', 'message' => 'Resource saved', 'data' => ['id' => 1]], JSON_PRETTY_PRINT),
                'destroy' => json_encode(['status' => 'success', 'message' => 'Resource deleted'], JSON_PRETTY_PRINT),
            };
            $md[] = $exampleResponse;
            $md[] = "```\n";

            // Response HTTP Codes
            $md[] = "**HTTP Response Codes:**\n";
            $md[] = "| Code | Description |";
            $md[] = "|------|------------|";
            $md[] = "| 200 | Success |";
            $md[] = "| 201 | Created |";
            $md[] = "| 400 | Bad Request / Validation error |";
            $md[] = "| 401 | Unauthorized |";
            $md[] = "| 404 | Not Found |";
            $md[] = "| 500 | Server Error |";

            // Notes / Optional Info
            $md[] = "\n**Notes:**\n- This endpoint is protected.\n- Use correct Bearer token.\n";
            $md[] = "---\n";
        }

        // Save to docs folder
        if (!is_dir(base_path('docs'))) {
            mkdir(base_path('docs'), 0755, true);
        }

        $filePath = base_path("docs/{$baseName}.md");
        file_put_contents($filePath, implode("\n", $md));

        $this->info("✅ Full API docs generated: docs/{$baseName}.md");
        return Command::SUCCESS;
    }
}
