# Antigravity Premium Laravel Architecture Installer
# This script scaffolds a complete, professional architecture into your project.

param(
    [string]$Target = ".",
    [switch]$Interactive = $true,
    [switch]$SkipDeps = $false,
    [switch]$Fresh = $false,
    [switch]$WithPortal = $false
)

$SourcePath = $PSScriptRoot

# 0. Fresh Laravel Installation Mode
if ($Fresh) {
    if ($Target -eq ".") {
        Write-Error "Please specify a Target folder name for a Fresh installation."
        exit
    }
    Write-Host "--- Installing Fresh Laravel Project ---" -ForegroundColor Yellow
    composer create-project laravel/laravel $Target
}

$ProjectName = (Get-Item $Target).Name

Write-Host "--- Initializing Antigravity Premium Architecture ---" -ForegroundColor Cyan
Write-Host "Project: $ProjectName" -ForegroundColor Gray
Write-Host "Source: $SourcePath" -ForegroundColor Gray

# 1. Define folder structure and files to copy
$FoldersToCopy = @("app", "bootstrap", "database", "docker", "docs", "resources", "routes", ".github", ".vscode")
$FilesToCopy = @("docker-compose.yml", ".editorconfig", "template_readme.md")

# 2. Scaffolding Folders and Files
foreach ($folder in $FoldersToCopy) {
    $src = Join-Path $SourcePath $folder
    $dest = Join-Path $Target $folder
    
    if (Test-Path $src) {
        if (-not (Test-Path $dest)) {
            New-Item -ItemType Directory -Path $dest -Force | Out-Null
        }
        Copy-Item -Path "$src\*" -Destination $dest -Recurse -Force
        Write-Host "[OK] Scaffolded folder: $folder" -ForegroundColor Green
    }
}

foreach ($file in $FilesToCopy) {
    $src = Join-Path $SourcePath $file
    $dest = Join-Path $Target $file
    
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination $dest -Force
        Write-Host "[OK] Scaffolded file: $file" -ForegroundColor Green
    }
}

# 3. Specialized Rule Generation
$rulesPath = Join-Path $Target ".clinerules"
if (-not (Test-Path $rulesPath)) {
    $clinerulesTemplate = Join-Path $SourcePath "docs\clinerules_content.md"
    if (Test-Path $clinerulesTemplate) {
        $rulesContent = Get-Content $clinerulesTemplate -Raw
        Set-Content -Path $rulesPath -Value $rulesContent
        Write-Host "[OK] Created .clinerules from template" -ForegroundColor Green
    }
}

# 4. Environment Setup
if (Test-Path (Join-Path $Target "composer.json")) {
    Write-Host "--- Running Environment Setup ---" -ForegroundColor Cyan
    
    # Copy .env.example if .env doesn't exist
    $envPath = Join-Path $Target ".env"
    $examplePath = Join-Path $Target ".env.example"
    if ((-not (Test-Path $envPath)) -and (Test-Path $examplePath)) {
        Copy-Item $examplePath $envPath
        Write-Host "[OK] Created .env from .env.example" -ForegroundColor Green
    }

    if (-not $SkipDeps) {
        $runComposer = $true
        if ($Interactive) {
            $choice = Read-Host "Do you want to run 'composer install'? (Y/n)"
            if ($choice -eq "n") { $runComposer = $false }
        }

        if ($runComposer) {
            Write-Host "Running composer install... (this may take a while)" -ForegroundColor Yellow
            composer install --quiet
            
            # Install Filament & Blueprint automatically if fresh
            if ($Fresh) {
                Write-Host "Installing Filament and Blueprint..." -ForegroundColor Yellow
                composer require "filament/filament:^3.2" --quiet
                composer require --dev "laravel-shift/blueprint" --quiet
            }
            
            php artisan key:generate --quiet
            Write-Host "[OK] Composer dependencies installed and Key generated" -ForegroundColor Green
        }
    }
}

# 5. Optional Modules Scaffolding
if ($WithPortal) {
    Write-Host "--- Scaffolding Optional Executive Portal ---" -ForegroundColor Yellow
    
    $optPath = Join-Path $SourcePath "stubs\optional\executive"
    
    if (Test-Path $optPath) {
        # Copy Controllers
        $destControllers = Join-Path $Target "app\Http\Controllers\Executive"
        New-Item -ItemType Directory -Path $destControllers -Force | Out-Null
        Copy-Item -Path "$optPath\Controllers\*" -Destination $destControllers -Force
        
        # Copy Middlewares
        $destMiddleware = Join-Path $Target "app\Http\Middleware"
        Copy-Item -Path "$optPath\Middleware\*" -Destination $destMiddleware -Force
        
        # Copy Views
        $destViews = Join-Path $Target "resources\views\executive"
        New-Item -ItemType Directory -Path $destViews -Force | Out-Null
        Copy-Item -Path "$optPath\views\*" -Destination $destViews -Recurse -Force
        
        # Append Routes
        $routeStubPath = Join-Path $optPath "routes.php.stub"
        if (Test-Path $routeStubPath) {
            $routeStub = Get-Content $routeStubPath -Raw
            Add-Content -Path (Join-Path $Target "routes\web.php") -Value "`n$routeStub"
            Write-Host "[OK] Executive Portal scaffolded and routes registered" -ForegroundColor Green
        }
    }
}

Write-Host "`n--- Premium Architecture Setup Complete! ---" -ForegroundColor Blue
Write-Host "Next steps:"
Write-Host "1. Check the documentation in /docs/plantilla-arquitectura.md"
Write-Host "2. Start your Docker stack: docker-compose up -d"
Write-Host "3. Log in through the Premium Login page at /admin/login"
Write-Host "4. Follow the 'Category' module blueprint to build your app."
