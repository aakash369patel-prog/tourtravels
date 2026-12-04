# Prints PHP version used by Apache (via XAMPP) for this project folder.
$probe = Join-Path $PSScriptRoot "..\public\.apache-php-check.php"
@'
<?php header('Content-Type: text/plain'); echo "Apache PHP: ".PHP_VERSION;
'@ | Set-Content -LiteralPath $probe -Encoding ASCII
$url = "http://tour-travels.test/.apache-php-check.php"
Write-Host "Open in browser (Apache must be running):"
Write-Host "  $url"
Write-Host ""
Write-Host "Laravel 12 needs PHP 8.2+. If you see 8.1.x, upgrade XAMPP PHP or use .\run-dev.ps1"