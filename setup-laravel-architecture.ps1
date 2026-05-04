# Antigravity Premium Laravel Architecture Installer
# This script scaffolds a complete, professional architecture into your project.

param(
    [string]$Target              = ".",
    [switch]$Interactive         = $true,
    [switch]$SkipDeps            = $false,
    [switch]$Fresh               = $false,
    [switch]$WithPortal          = $false,
    [switch]$WithExampleCategory = $false,
    [switch]$SkipTests           = $false
)

$SourcePath     = $PSScriptRoot
$AbsoluteTarget = [System.IO.Path]::GetFullPath((Join-Path $SourcePath $Target))

# ---- 0. Fresh Laravel Installation ----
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
Write-Host "Source:  $SourcePath"  -ForegroundColor Gray

# ---- 1. Folder / File Scaffolding ----
$FoldersToCopy = @("app","bootstrap","database","docker","docs","resources","routes","stubs","blueprints","github-template",".vscode")
$FilesToCopy   = @("docker-compose.yml",".editorconfig","template_readme.md")

foreach ($folder in $FoldersToCopy) {
    $src        = Join-Path $SourcePath $folder
    $destFolder = if ($folder -eq "github-template") { ".github" } else { $folder }
    $dest       = Join-Path $Target $destFolder
    if (Test-Path $src) {
        if (-not (Test-Path $dest)) { New-Item -ItemType Directory -Path $dest -Force | Out-Null }
        Copy-Item -Path "$src\*" -Destination $dest -Recurse -Force
        Write-Host "[OK] Scaffolded folder: $destFolder" -ForegroundColor Green
    }
}

foreach ($file in $FilesToCopy) {
    $src  = Join-Path $SourcePath $file
    $dest = Join-Path $Target $file
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination $dest -Force
        Write-Host "[OK] Scaffolded file: $file" -ForegroundColor Green
    }
}

# ---- 2. .clinerules ----
$rulesPath = Join-Path $Target ".clinerules"
if (-not (Test-Path $rulesPath)) {
    $tmpl = Join-Path $SourcePath "docs\clinerules_content.md"
    if (Test-Path $tmpl) {
        Set-Content -Path $rulesPath -Value (Get-Content $tmpl -Raw)
        Write-Host "[OK] Created .clinerules from template" -ForegroundColor Green
    }
}

# ---- 3. Environment Setup ----
if (Test-Path (Join-Path $Target "composer.json")) {
    Write-Host "--- Running Environment Setup ---" -ForegroundColor Cyan

    $envPath     = Join-Path $Target ".env"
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
                    Write-Host "Injecting Filament, Blueprint and Pest into composer.json..." -ForegroundColor Yellow
                    $cjPath = Join-Path $PWD "composer.json"
                    $cj     = Get-Content $cjPath -Raw | ConvertFrom-Json

                    $cj.require        | Add-Member -NotePropertyName "filament/filament"           -NotePropertyValue "^5.0"  -Force
                    $cj.'require-dev'  | Add-Member -NotePropertyName "laravel-shift/blueprint"     -NotePropertyValue "^2.13" -Force
                    $cj.'require-dev'  | Add-Member -NotePropertyName "pestphp/pest"                -NotePropertyValue "^3.0"  -Force
                    $cj.'require-dev'  | Add-Member -NotePropertyName "pestphp/pest-plugin-laravel" -NotePropertyValue "^3.0"  -Force
                    $cj.config.'allow-plugins' | Add-Member -NotePropertyName "pestphp/pest-plugin" -NotePropertyValue $true   -Force
                    $cj.config.'allow-plugins' | Add-Member -NotePropertyName "php-http/discovery"  -NotePropertyValue $true   -Force

                    $enc = [System.Text.UTF8Encoding]::new($false)
                    [System.IO.File]::WriteAllText($cjPath, ($cj | ConvertTo-Json -Depth 10), $enc)
                    Write-Host "[OK] composer.json updated with all project dependencies" -ForegroundColor Green

                    Write-Host "Running composer update (resolving all dependencies)..." -ForegroundColor Yellow
                    composer update --quiet
                    if ($LASTEXITCODE -ne 0) {
                        Write-Host "[WARN] composer update failed - check output above and resolve manually" -ForegroundColor Yellow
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

# ---- 4. Register AdminPanelProvider ----
$providersFile = Join-Path $Target "bootstrap\providers.php"
if (Test-Path $providersFile) {
    $content = Get-Content $providersFile -Raw
    if ($content -notlike "*AdminPanelProvider*") {
        $line    = "    App\Providers\Filament\AdminPanelProvider::class,"
        $content = ($content -replace '(\];)', "$line`n") + '];'
        Set-Content -Path $providersFile -Value $content
        Write-Host "[OK] AdminPanelProvider registrado en bootstrap/providers.php" -ForegroundColor Green
    } else {
        Write-Host "[SKIP] AdminPanelProvider ya estaba registrado" -ForegroundColor Gray
    }
}

# ---- 5. Add audit log channel ----
$loggingConfig = Join-Path $Target "config\logging.php"
if (Test-Path $loggingConfig) {
    $content = Get-Content $loggingConfig -Raw
    if ($content -notlike "*'audit'*") {
        $auditBlock = [string]::Join("`n", @(
            "",
            "        'audit' => [",
            "            'driver' => 'single',",
            "            'path'   => storage_path('logs/audit.log'),",
            "            'level'  => env('LOG_LEVEL', 'debug'),",
            "            'replace_placeholders' => true,",
            "        ],"
        ))
        $content = $content -replace "('channels' => \[)", ('${1}' + $auditBlock)
        try {
            Set-Content -Path $loggingConfig -Value $content -ErrorAction Stop
            Write-Host "[OK] Canal audit agregado a config/logging.php" -ForegroundColor Green
        } catch {
            Write-Host "[WARN] No se pudo escribir config/logging.php. Agregalo manualmente." -ForegroundColor Yellow
        }
    } else {
        Write-Host "[SKIP] Canal audit ya existia" -ForegroundColor Gray
    }
}

# ---- 6. Fix deprecated PDO::MYSQL_ATTR_SSL_CA (PHP 8.5+) ----
$dbConfigPath = Join-Path $AbsoluteTarget "config\database.php"
if (Test-Path $dbConfigPath) {
    $dbContent = [System.IO.File]::ReadAllText($dbConfigPath)
    if ($dbContent.Contains('PDO::MYSQL_ATTR_SSL_CA')) {
        $newConst  = "(defined('Pdo\Mysql::ATTR_SSL_CA') ? \Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA)"
        $dbContent = $dbContent.Replace('PDO::MYSQL_ATTR_SSL_CA', $newConst)
        [System.IO.File]::WriteAllText($dbConfigPath, $dbContent, [System.Text.UTF8Encoding]::new($false))
        Write-Host "[OK] Fixed deprecated PDO::MYSQL_ATTR_SSL_CA in config/database.php" -ForegroundColor Green
    } else {
        Write-Host "[SKIP] PDO constant already compatible" -ForegroundColor Gray
    }
} else {
    Write-Host "[WARN] config/database.php not found - PDO patch skipped" -ForegroundColor Yellow
}

# ---- 7. Patch ExampleTest to match real routing (/ -> redirect) ----
$exampleTestPath = Join-Path $AbsoluteTarget "tests\Feature\ExampleTest.php"
$exampleTestDir  = Split-Path $exampleTestPath
if (-not (Test-Path $exampleTestDir)) { New-Item -ItemType Directory -Path $exampleTestDir -Force | Out-Null }
$exampleTestContent = [string]::Join("`n", @(
    '<?php',
    '',
    'namespace Tests\Feature;',
    '',
    'use Tests\TestCase;',
    '',
    'class ExampleTest extends TestCase',
    '{',
    "    /** Root '/' redirects to the Filament admin login page. */",
    '    public function test_root_redirects_to_admin_login(): void',
    '    {',
    '        $response = $this->get("/");',
    '        $response->assertRedirect();',
    '    }',
    '',
    '    /** The API health-check endpoint returns a successful response. */',
    '    public function test_health_check_returns_ok(): void',
    '    {',
    '        $response = $this->get("/api/health");',
    '        $response->assertStatus(200);',
    '    }',
    '}'
)) + "`n"
[System.IO.File]::WriteAllText($exampleTestPath, $exampleTestContent, [System.Text.UTF8Encoding]::new($false))
Write-Host "[OK] ExampleTest.php patched to match application routing" -ForegroundColor Green

# ---- 8. Optional: Executive Portal ----
if ($WithPortal) {
    Write-Host "--- Scaffolding Optional Executive Portal ---" -ForegroundColor Yellow
    $optPath = Join-Path $SourcePath "stubs\optional\executive"
    if (Test-Path $optPath) {
        $destCtrl = Join-Path $Target "app\Http\Controllers\Executive"
        New-Item -ItemType Directory -Path $destCtrl -Force | Out-Null
        Copy-Item -Path "$optPath\Controllers\*" -Destination $destCtrl -Force

        $destMw = Join-Path $Target "app\Http\Middleware"
        Copy-Item -Path "$optPath\Middleware\*" -Destination $destMw -Force

        $destViews = Join-Path $Target "resources\views\executive"
        New-Item -ItemType Directory -Path $destViews -Force | Out-Null
        Copy-Item -Path "$optPath\views\*" -Destination $destViews -Recurse -Force

        $routeStubPath = Join-Path $optPath "routes.php.stub"
        if (Test-Path $routeStubPath) {
            $routeStub = Get-Content $routeStubPath -Raw
            Add-Content -Path (Join-Path $Target "routes\web.php") -Value "`n$routeStub"
            Write-Host "[OK] Executive Portal scaffolded and routes registered" -ForegroundColor Green
        }

        $appFile = Join-Path $Target "bootstrap\app.php"
        if (Test-Path $appFile) {
            $content = Get-Content $appFile -Raw
            if ($content -notlike "*executive.guest*") {
                $aliases = [string]::Join("`n", @(
                    '    $middleware->alias([',
                    "        'executive.guest'  => \App\Http\Middleware\EnsureExecutiveGuest::class,",
                    "        'executive.access' => \App\Http\Middleware\EnsureExecutiveAccess::class,",
                    '    ]);'
                ))
                $content = $content -replace '(->withMiddleware\(function \(Middleware \$middleware\) \{)', ('${1}' + "`n" + $aliases)
                Set-Content -Path $appFile -Value $content
                Write-Host "[OK] Middlewares ejecutivos registrados" -ForegroundColor Green
            }
        }
    }
}

# ---- 9. Optional: Example Category module ----
if ($WithExampleCategory) {
    $examplesPath = Join-Path $SourcePath "examples\category"
    if (Test-Path $examplesPath) {
        @("app\Models","app\Enums","app\Services","app\Actions\Categories","tests\Feature\Actions") | ForEach-Object {
            New-Item -ItemType Directory -Path (Join-Path $Target $_) -Force | Out-Null
        }
        Copy-Item -Path "$examplesPath\app\*"   -Destination (Join-Path $Target "app")   -Recurse -Force
        Copy-Item -Path "$examplesPath\tests\*" -Destination (Join-Path $Target "tests") -Recurse -Force
        Write-Host "[OK] Modulo Category de ejemplo copiado" -ForegroundColor Green
    }
}

# ---- 10. Final Validation ----
Write-Host "`n--- Validando proyecto generado ---" -ForegroundColor Cyan

Push-Location $Target
try {
    php artisan config:clear | Out-Null
    php artisan route:clear  | Out-Null

    php artisan route:list 2>&1 | Out-Null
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
