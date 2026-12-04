$php  = "C:\wamp64\bin\php\php8.2.0\php.exe"
$ini  = Join-Path $PSScriptRoot "php-cli.ini"
$root = Split-Path -Parent $PSScriptRoot
Set-Location -LiteralPath $root
& $php -c $ini artisan @args