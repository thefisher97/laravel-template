<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeArchitectureCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:architecture {name : The name of the module/entity}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate Premium Architecture layers (Enum, Action, Service)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));

        $this->info("🚀 Generating Premium Architecture for: {$name}");

        $this->generateEnum($name);
        $this->generateAction($name);
        $this->generateService($name);

        $this->info("\n✨ Architecture layers created successfully!");
        $this->comment("Next: Define your fields in the Enum and business logic in the Action.");

        return self::SUCCESS;
    }

    protected function generateEnum(string $name): void
    {
        $targetPath = app_path("Enums/{$name}Status.php");
        $this->makeDirectory(dirname($targetPath));

        $content = $this->getStubContent('enum.stub', [
            '{{ namespace }}' => 'App\Enums',
            '{{ class }}' => "{$name}Status",
        ]);

        File::put($targetPath, $content);
        $this->line("- Created: app/Enums/{$name}Status.php", 'info');
    }

    protected function generateAction(string $name): void
    {
        $className = "Create{$name}";
        $targetPath = app_path("Actions/{$name}/{$className}.php");
        $this->makeDirectory(dirname($targetPath));

        $content = $this->getStubContent('action.stub', [
            '{{ namespace }}' => "App\Actions\\{$name}",
            '{{ class }}' => $className,
        ]);

        File::put($targetPath, $content);
        $this->line("- Created: app/Actions/{$name}/{$className}.php", 'info');
    }

    protected function generateService(string $name): void
    {
        $className = "{$name}Service";
        $targetPath = app_path("Services/{$className}.php");
        $this->makeDirectory(dirname($targetPath));

        $content = $this->getStubContent('service.stub', [
            '{{ namespace }}' => 'App\Services',
            '{{ class }}' => $className,
        ]);

        File::put($targetPath, $content);
        $this->line("- Created: app/Services/{$className}.php", 'info');
    }

    protected function getStubContent(string $stubName, array $replacements): string
    {
        $stubPath = base_path("stubs/{$stubName}");

        if (! File::exists($stubPath)) {
            $this->error("Stub not found: {$stubPath}");
            exit(1);
        }

        $content = File::get($stubPath);

        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $content
        );
    }

    protected function makeDirectory(string $path): void
    {
        if (! File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }
    }
}
