<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateDbSchema extends Command
{
    protected $signature = 'docs:db-schema';
    protected $description = 'Generate Markdown documentation for all database tables';

    public function handle(): int
    {
        $tables = DB::select('SHOW TABLES');

        // Get database name dynamically
        $dbName = env('DB_DATABASE');

        $tableKey = "Tables_in_{$dbName}";

        $md = [];
        $md[] = "# Database Schema Documentation\n";
        $md[] = "Database: `{$dbName}`\n";
        $md[] = "---\n";

        foreach ($tables as $tableObj) {
            $tableName = $tableObj->$tableKey;
            $md[] = "## Table: `{$tableName}`\n";

            // Get columns for this table
            $columns = DB::select("SHOW FULL COLUMNS FROM `{$tableName}`");

            $md[] = "| Column | Type | Null | Key | Default | Extra | Comment |";
            $md[] = "|--------|------|------|-----|---------|-------|---------|";

            foreach ($columns as $col) {
                $md[] = "| {$col->Field} | {$col->Type} | {$col->Null} | {$col->Key} | {$col->Default} | {$col->Extra} | {$col->Comment} |";
            }

            $md[] = "\n---\n";
        }

        if (!is_dir(base_path('docs'))) {
            mkdir(base_path('docs'), 0755, true);
        }

        $filePath = base_path('docs/DatabaseSchema.md');
        file_put_contents($filePath, implode("\n", $md));

        $this->info("✅ Database schema Markdown generated: docs/DatabaseSchema.md");

        return Command::SUCCESS;
    }
}
