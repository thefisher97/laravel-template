$f = 'C:\xampp\htdocs\1.project-template\setup-laravel-architecture.ps1'
$errs = $null
[void][System.Management.Automation.Language.Parser]::ParseFile($f, [ref]$null, [ref]$errs)
if ($errs.Count -eq 0) {
    Write-Host 'PARSE OK - 0 errors' -ForegroundColor Green
} else {
    Write-Host ("PARSE ERRORS: " + $errs.Count) -ForegroundColor Red
    $errs | ForEach-Object { Write-Host ("  Line " + $_.Extent.StartLineNumber + ": " + $_.Message) }
}
