# Fast local run: PHP 8.2 (Laravel 12) + SQLite until XAMPP MySQL is healthy.
$ErrorActionPreference = "Stop"
. (Join-Path $PSScriptRoot "project-php.ps1") -ErrorAction SilentlyContinue
$php = "C:\wamp64\bin\php\php8.2.0\php.exe"
$ini = Join-Path $PSScriptRoot "php-cli.ini"
$root = Split-Path -Parent $PSScriptRoot
Set-Location -LiteralPath $root

if (-not (Test-Path "vendor\autoload.php")) {
    & $php -c $ini "C:\composer\composer.phar" install --no-interaction
}

if (-not (Test-Path "database\database.sqlite")) {
    New-Item -ItemType File -Path "database\database.sqlite" | Out-Null
    & $php -c $ini artisan migrate --seed --force
}

& (Join-Path $PSScriptRoot "run-dev.ps1")