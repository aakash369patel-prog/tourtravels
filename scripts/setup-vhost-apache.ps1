# Verifies Apache vhost + hosts for http://tour-travels.test (run hosts script as Admin first).
$ErrorActionPreference = "Stop"
$apacheConf = "D:\xampp\apache\conf\extra\httpd-vhosts.conf"
$marker = "tour-travels.test"
$httpd = "D:\xampp\apache\bin\httpd.exe"

if (-not (Test-Path $apacheConf)) {
    Write-Error "Apache vhosts file not found: $apacheConf"
}

$vhosts = Get-Content -LiteralPath $apacheConf -Raw
if ($vhosts -notmatch [regex]::Escape($marker)) {
    Write-Host "VirtualHost for $marker is missing from httpd-vhosts.conf."
    Write-Host "Add the block from scripts\httpd-tour-travels-vhost.conf (and a localhost VirtualHost first)."
    exit 1
}

& $httpd -t
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Host "Apache config OK. Restart Apache in XAMPP Control Panel."
Write-Host "Open: http://tour-travels.test"