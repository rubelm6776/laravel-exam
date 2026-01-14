<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateArchitectureOverview extends Command
{
    protected $signature = 'docs:architecture';
    protected $description = 'Generate Markdown Architecture Overview';

    public function handle(): int
    {
        $md = [];
        $md[] = "# Project Architecture Overview\n";
        $md[] = "This document provides a high-level view of the Laravel project architecture, modules, and relationships.\n";
        $md[] = "---\n";

        // 1. Directory Structure
        $md[] = "## 1. Directory Structure\n";
        $dirs = [
            'app/Console' => 'Artisan commands and scheduled tasks',
            'app/Exceptions' => 'Application exceptions',
            'app/Http/Controllers' => 'Controllers (API & Web)',
            'app/Models' => 'Eloquent models',
            'app/Http/Requests' => 'FormRequest classes for validation',
            'app/Services' => 'Service classes (business logic)',
            'routes' => 'Route definitions (web.php, api.php)',
            'database/migrations' => 'Database migrations',
            'database/seeders' => 'Database seeders',
            'resources/views' => 'Blade templates',
            'resources/lang' => 'Localization files',
            'public' => 'Public assets',
        ];

        foreach ($dirs as $dir => $desc) {
            $md[] = "- `{$dir}` : {$desc}";
        }
        $md[] = "\n---\n";

        // 2. Models
        $md[] = "## 2. Models\n";
        $models = File::allFiles(app_path('Models'));
        if (count($models) > 0) {
            foreach ($models as $model) {
                $name = $model->getFilename();
                $md[] = "- {$name}";
            }
        } else {
            $md[] = "- No models found";
        }
        $md[] = "\n---\n";

        // 3. Controllers
        $md[] = "## 3. Controllers\n";
        $controllers = File::allFiles(app_path('Http/Controllers'));
        foreach ($controllers as $controller) {
            $name = str_replace(app_path('Http/Controllers') . '/', '', $controller->getRelativePathname());
            $md[] = "- `{$name}`";
        }
        $md[] = "\n---\n";

        // 4. Routes
        $md[] = "## 4. Routes Overview\n";
        $md[] = "- `routes/web.php` : Web routes";
        $md[] = "- `routes/api.php` : API routes (see API docs for details)\n";
        $md[] = "- API Docs: [docs/API Docs](docs/)\n";
        $md[] = "- DB Schema Docs: [docs/DatabaseSchema.md](docs/DatabaseSchema.md)\n";
        $md[] = "\n---\n";

        // 5. Authentication / Authorization
        $md[] = "## 5. Authentication / Authorization\n";
        $md[] = "- Authentication: Laravel Sanctum / JWT (as applicable)";
        $md[] = "- Roles & Permissions handled via middleware";
        $md[] = "\n---\n";

        // 6. Notes / Deployment
        $md[] = "## 6. Deployment / Environment\n";
        $md[] = "- Docker-based setup (`docker-compose.yml`)";
        $md[] = "- `.env` configuration for database, cache, queue, mail";
        $md[] = "- CI/CD pipeline (if available)";

        // Save to docs
        if (!is_dir(base_path('docs'))) {
            mkdir(base_path('docs'), 0755, true);
        }

        $filePath = base_path('docs/ArchitectureOverview.md');
        file_put_contents($filePath, implode("\n", $md));

        $this->info("✅ Architecture Overview generated: docs/ArchitectureOverview.md");
        return Command::SUCCESS;
    }
}
