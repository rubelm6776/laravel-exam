<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateSetupDocs extends Command
{
    protected $signature = 'docs:setup';
    protected $description = 'Generate Laravel 12 setup instruction markdown file';

    public function handle(): int
    {
        $lines = [

            '# Laravel 12 Project Setup Guide',
            '',
            'This document explains how to set up and run the Laravel 12 project.',
            '',
            '---',
            '',
            '## 1. System Requirements',
            '',
            '- PHP >= 8.2',
            '- Composer >= 2.x',
            '- MySQL / PostgreSQL',
            '- Node.js >= 18.x',
            '- NPM or Yarn',
            '- Docker & Docker Compose (optional)',
            '',
            '---',
            '',
            '## 2. Clone the Repository',
            '',
            '```bash',
            'git clone <repository-url>',
            'cd <project-directory>',
            '```',
            '',
            '---',
            '',
            '## 3. Install Backend Dependencies',
            '',
            '```bash',
            'composer install',
            '```',
            '',
            '---',
            '',
            '## 4. Install Frontend Dependencies (Optional)',
            '',
            '```bash',
            'npm install',
            'npm run build',
            '```',
            '',
            '---',
            '',
            '## 5. Environment Configuration',
            '',
            '```bash',
            'cp .env.example .env',
            'php artisan key:generate',
            '```',
            '',
            'Update database credentials in `.env`.',
            '',
            '---',
            '',
            '## 6. Database Setup',
            '',
            '```bash',
            'php artisan migrate',
            'php artisan db:seed',
            '```',
            '',
            '---',
            '',
            '## 7. Storage & Permissions',
            '',
            '```bash',
            'php artisan storage:link',
            'chmod -R 775 storage bootstrap/cache',
            '```',
            '',
            '---',
            '',
            '## 8. Clear Cache',
            '',
            '```bash',
            'php artisan optimize:clear',
            '```',
            '',
            '---',
            '',
            '## 9. Run the Application',
            '',
            '```bash',
            'php artisan serve',
            '```',
            '',
            'Application URL:',
            '',
            'http://127.0.0.1:8000',
            '',
            '---',
            '',
            '## 10. Docker Setup (Optional)',
            '',
            '```bash',
            'docker-compose up -d --build',
            'docker-compose exec app php artisan migrate',
            '```',
            '',
            '---',
            '',
            '## 11. Useful Artisan Commands',
            '',
            '```bash',
            'php artisan route:list',
            'php artisan migrate:fresh --seed',
            'php artisan cache:clear',
            'php artisan queue:work',
            '```',
            '',
            '---',
            '',
            '## 12. Documentation',
            '',
            '- Setup Guide: docs/SetupGuide.md',
            '- Architecture: docs/ArchitectureOverview.md',
            '- Database Schema: docs/DatabaseSchema.md',
            '- API Docs: docs/',
            '',
        ];

        if (!is_dir(base_path('docs'))) {
            mkdir(base_path('docs'), 0755, true);
        }

        file_put_contents(
            base_path('docs/SetupGuide.md'),
            implode(PHP_EOL, $lines)
        );

        $this->info('✅ docs/SetupGuide.md generated successfully');

        return Command::SUCCESS;
    }
}
