# Run once as Administrator: maps tour-travels.test to this machine.
# Right-click PowerShell -> Run as administrator, then:
#   Set-ExecutionPolicy -Scope Process Bypass; & "D:\xampp\htdocs\tour and travels\scripts\setup-vhost-hosts.ps1"

$hostsPath = "$env:SystemRoot\System32\drivers\etc\hosts"
$entry = "127.0.0.1`t tour-travels.test www.tour-travels.test"
$marker = "tour-travels.test"

$content = Get-Content $hostsPath -Raw -ErrorAction Stop
if ($content -match [regex]::Escape($marker)) {
    Write-Host "Hosts entry already present."
} else {
    Add-Content -Path $hostsPath -Value "`n# Laravel Tour and Travels`n$entry"
    Write-Host "Added: $entry"
}

Write-Host "Restart Apache from XAMPP Control Panel, then open http://tour-travels.test"