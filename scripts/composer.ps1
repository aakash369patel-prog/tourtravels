# Always run Composer with PHP 8.2 + project extensions (OpenSSL for Packagist).
$php  = "C:\wamp64\bin\php\php8.2.0\php.exe"
$ini  = Join-Path $PSScriptRoot "php-cli.ini"
$phar = "C:\composer\composer.phar"
if (-not (Test-Path $phar)) { $phar = (Get-Command composer -ErrorAction Stop).Source }

& $php -c $ini $phar @args