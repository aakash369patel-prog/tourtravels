# Project PHP 8.2 CLI — matches Laravel 12 requirement (XAMPP Apache is still PHP 8.1).
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$PhpExe = "C:\wamp64\bin\php\php8.2.0\php.exe"
$PhpIni = Join-Path $PSScriptRoot "php-cli.ini"

if (-not (Test-Path $PhpExe)) {
    throw "PHP 8.2 not found at $PhpExe. Install WAMP PHP 8.2 or update this path."
}

$env:PHPRC = $PhpIni
Set-Location -LiteralPath $ProjectRoot

function Invoke-ProjectPhp {
    param([Parameter(ValueFromRemainingArguments = $true)][string[]]$Args)
    & $PhpExe -c $PhpIni @Args
}

function Invoke-ProjectComposer {
    param([Parameter(ValueFromRemainingArguments = $true)][string[]]$Args)
    $composer = (Get-Command composer -ErrorAction Stop).Source
    & $PhpExe -c $PhpIni $composer @Args
}

Export-ModuleMember -Function Invoke-ProjectPhp, Invoke-ProjectComposer -ErrorAction SilentlyContinue