# One-shot: ensure MySQL (XAMPP), then start Laravel on PHP 8.2 (Laravel 12; Apache mod_php is PHP 8.1).
$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
$php  = "C:\wampp64\bin\php\php8.2.0\php.exe"
$ini  = Join-Path $PSScriptRoot "php-cli.ini"
if (-not (Test-Path $php)) { $php = "C:\wamp64\bin\php\php8.2.0\php.exe" }

if (-not (Get-Process mysqld -ErrorAction SilentlyContinue)) {
    Write-Host "Start MySQL from XAMPP Control Panel, then run this script again."
    exit 1
}

Set-Location -LiteralPath $root
$env:PHPRC = $ini

Write-Host "Checking database..."
& $php -c $ini artisan migrate --force 2>&1 | Out-Host
& $php -c $ini artisan db:seed --force 2>&1 | Out-Host

& (Join-Path $PSScriptRoot "run-dev.ps1")