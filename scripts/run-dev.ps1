# Laravel 12 needs PHP 8.2 CLI. XAMPP Apache/mod_php is PHP 8.1 — use this dev server or upgrade XAMPP PHP.
$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
$php  = "C:\wamp64\bin\php\php8.2.0\php.exe"
$ini  = Join-Path $PSScriptRoot "php-cli.ini"
$port = if ($env:APP_PORT) { $env:APP_PORT } else { 8000 }
# -c ensures the built-in server and workers load mbstring/openssl (PHPRC alone is unreliable on Windows).
$env:PHPRC = $ini

if (-not (Get-Process mysqld -ErrorAction SilentlyContinue)) {
    Write-Host "Starting MySQL..."
    Start-Process -FilePath "d:\xampp\mysql\bin\mysqld.exe" `
        -ArgumentList '--defaults-file=d:\xampp\mysql\bin\my.ini' -WindowStyle Hidden
    Start-Sleep -Seconds 4
}

$serverRouter = Join-Path $root "server.php"
$public = Join-Path $root "public"

Set-Location $root
Write-Host "Laravel dev server: http://127.0.0.1:$port"
Write-Host "(Stop with Ctrl+C; keep this window open.)"
& $php -c $ini -S "127.0.0.1:$port" -t $public $serverRouter