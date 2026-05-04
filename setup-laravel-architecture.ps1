# Antigravity Premium Laravel Architecture Installer
# This script scaffolds a complete, professional architecture into your project.

param(
    [string]$Target     = ".",
    [switch]$Interactive = $true,
    [switch]$SkipDeps   = $false,
    [switch]$Fresh      = $false,
    [switch]$WithPortal = $false,
    [switch]$WithExampleCategory = $false,
    [switch]$SkipTests  = $false
)

$SourcePath = $PSScriptRoot

# 0. Fresh Laravel Installation Mode
if ($Fresh) {
    if ($Target -eq ".") {
        Write-Error "Please specify a Target folder name for a Fresh installation."
        exit
    }
    Write-Host "--- Installing Fresh Laravel Project (Laravel 12) ---" -ForegroundColor Yellow
    composer create-project laravel/laravel:^12.0 $Target
}

$ProjectName = (Get-Item $Target).Name

Write-Host "--- Initializing Antigravity Premium Architecture ---" -ForegroundColor Cyan
Write-Host "Project: $ProjectName" -ForegroundColor Gray
Write-Host "Source: $SourcePath" -ForegroundColor Gray

# 1. Define folder structure and files to copy
$FoldersToCopy = @("app", "bootstrap", "database", "docker", "docs", "resources", "routes", "stubs", "blueprints", "github-template", ".vscode")
$FilesToCopy = @("docker-compose.yml", ".editorconfig", "template_readme.md")

# 2. Scaffolding Folders and Files
foreach ($folder in $FoldersToCopy) {
    $src = Join-Path $SourcePath $folder
    $destFolder = if ($folder -eq "github-template") { ".github" } else { $folder }
    $dest = Join-Path $Target $destFolder
    
    if (Test-Path $src) {
        if (-not (Test-Path $dest)) {
            New-Item -ItemType Directory -Path $dest -Force | Out-Null
        }
        Copy-Item -Path "$src\*" -Destination $dest -Recurse -Force
        Write-Host "[OK] Scaffolded folder: $destFolder" -ForegroundColor Green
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
            Push-Location $Target
            try {
                if ($Fresh) {
                    # Inject all packages into composer.json before a single resolution pass.
                    # Running separate `composer require` calls against an existing lock file
                    # causes constraint conflicts with packages like Filament 5.
                    Write-Host "Injecting Filament, Blueprint and Pest into composer.json..." -ForegroundColor Yellow
                    $composerJsonPath = Join-Path $PWD "composer.json"
                    $composerData = Get-Content $composerJsonPath -Raw | ConvertFrom-Json

                    $composerData.require | Add-Member -NotePropertyName "filament/filament" -NotePropertyValue "^5.0" -Force

                    $composerData.'require-dev' | Add-Member -NotePropertyName "laravel-shift/blueprint"       -NotePropertyValue "^2.13" -Force
                    $composerData.'require-dev' | Add-Member -NotePropertyName "pestphp/pest"                  -NotePropertyValue "^3.0"  -Force
                    $composerData.'require-dev' | Add-Member -NotePropertyName "pestphp/pest-plugin-laravel"   -NotePropertyValue "^3.0"  -Force

                    # Ensure plugins required by Filament and Pest are allowed
                    $composerData.config.'allow-plugins' | Add-Member -NotePropertyName "pestphp/pest-plugin" -NotePropertyValue $true -Force
                    $composerData.config.'allow-plugins' | Add-Member -NotePropertyName "php-http/discovery"  -NotePropertyValue $true -Force

                    $jsonContent = $composerData | ConvertTo-Json -Depth 10
                    $utf8NoBom = New-Object System.Text.UTF8Encoding $False
                    [System.IO.File]::WriteAllText($composerJsonPath, $jsonContent, $utf8NoBom)
                    Write-Host "[OK] composer.json updated with all project dependencies" -ForegroundColor Green

                    Write-Host "Running composer update (resolving all dependencies)..." -ForegroundColor Yellow
                    composer update --quiet
                    if ($LASTEXITCODE -ne 0) {
                        Write-Host "[WARN] composer update failed â€” check output above and resolve manually" -ForegroundColor Yellow
                    }

                    php artisan pest:install --quiet
                } else {
                    Write-Host "Running composer install... (this may take a while)" -ForegroundColor Yellow
                    composer install --quiet
                }

                php artisan key:generate --quiet
                Write-Host "[OK] Composer dependencies installed and key generated" -ForegroundColor Green
            } finally {
                Pop-Location
            }
        }
    }
}

# Registrar AdminPanelProvider en bootstrap/providers.php del proyecto generado
$providersFile = Join-Path $Target "bootstrap\providers.php"
if (Test-Path $providersFile) {
    $content = Get-Content $providersFile -Raw
    $providerClass = "    App\Providers\Filament\AdminPanelProvider::class,"

    if ($content -notlike "*AdminPanelProvider*") {
        $content = ($content -replace '(\];)', "$providerClass`n") + '];'
        Set-Content -Path $providersFile -Value $content
        Write-Host "[OK] AdminPanelProvider registrado en bootstrap/providers.php" -ForegroundColor Green
    } else {
        Write-Host "[SKIP] AdminPanelProvider ya estaba registrado" -ForegroundColor Gray
    }
}

# Agregar canal audit a config/logging.php del proyecto generado
$loggingConfig = Join-Path $Target "config\logging.php"
if (Test-Path $loggingConfig) {
    $content = Get-Content $loggingConfig -Raw
    if ($content -notlike "*'audit'*") {
        $auditChannel = @"

        'audit' => [
            'driver' => 'single',
            'path' => storage_path('logs/audit.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],
"@
        $content = $content -replace "('channels' => \[)", ('${1}' + $auditChannel)
        try {
            Set-Content -Path $loggingConfig -Value $content -ErrorAction Stop
            Write-Host "[OK] Canal audit agregado a config/logging.php" -ForegroundColor Green
        } catch {
            Write-Host "[WARN] No se pudo escribir config/logging.php (archivo en uso). AgrÃ©galo manualmente." -ForegroundColor Yellow
        }
    } else {
        Write-Host "[SKIP] Canal audit ya existia" -ForegroundColor Gray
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

        # Registrar aliases de middleware ejecutivo en bootstrap/app.php
        $appFile = Join-Path $Target "bootstrap\app.php"
        if (Test-Path $appFile) {
            $content = Get-Content $appFile -Raw
            if ($content -notlike "*executive.guest*") {
                $aliases = @"
    `$middleware->alias([
        'executive.guest'  => \App\Http\Middleware\EnsureExecutiveGuest::class,
        'executive.access' => \App\Http\Middleware\EnsureExecutiveAccess::class,
    ]);
"@
                $content = $content -replace '(->withMiddleware\(function \(Middleware \$middleware\) \{)', ('$1' + "`n" + $aliases)
                Set-Content -Path $appFile -Value $content
                Write-Host "[OK] Middlewares ejecutivos registrados" -ForegroundColor Green
            }
        }
    }
}

# Copiar modulo Category de ejemplo si se solicita
if ($WithExampleCategory) {
    $examplesPath = Join-Path $SourcePath "examples\category"
    if (Test-Path $examplesPath) {
        $dirs = @("app\Models", "app\Enums", "app\Services", "app\Actions\Categories", "tests\Feature\Actions")
        foreach ($dir in $dirs) {
            $dest = Join-Path $Target $dir
            New-Item -ItemType Directory -Path $dest -Force | Out-Null
        }
        Copy-Item -Path "$examplesPath\app\*"   -Destination (Join-Path $Target "app")   -Recurse -Force
        Copy-Item -Path "$examplesPath\tests\*" -Destination (Join-Path $Target "tests") -Recurse -Force
        Write-Host "[OK] Modulo Category de ejemplo copiado" -ForegroundColor Green
    }
}

# ============================================================
# Validacion Final
# ============================================================
Write-Host "`n--- Validando proyecto generado ---" -ForegroundColor Cyan

Push-Location $Target
try {
    php artisan config:clear | Out-Null
    php artisan route:clear  | Out-Null

    $routeCheck = php artisan route:list 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[OK] Routes OK" -ForegroundColor Green
    } else {
        Write-Host "[WARN] Routes check failed - review manually" -ForegroundColor Yellow
    }

    if (-not $SkipTests) {
        Write-Host "Running tests..." -ForegroundColor Yellow
        php artisan test
        if ($LASTEXITCODE -eq 0) {
            Write-Host "[OK] Tests OK" -ForegroundColor Green
        } else {
            Write-Host "[WARN] Some tests failed" -ForegroundColor Yellow
        }
    }
} finally {
    Pop-Location
}

Write-Host "`n--- Premium Architecture Setup Complete! ---" -ForegroundColor Blue
Write-Host "Project: $ProjectName" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:"
Write-Host "  cd $Target"
Write-Host "  php artisan migrate"
Write-Host "  php artisan serve"
Write-Host ""
Write-Host "Admin panel: http://127.0.0.1:8000/admin/login"
Write-Host "Health check: http://127.0.0.1:8000/api/health"
Write-Host ""
Write-Host "Once verified, you can delete the template:"
Write-Host "  cd .."
Write-Host "  Remove-Item .\laravel-template -Recurse"
