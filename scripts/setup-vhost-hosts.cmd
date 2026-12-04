@echo off
:: Double-click or run as Administrator to add tour-travels.test to the hosts file.
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo Requesting Administrator...
    powershell -Command "Start-Process -FilePath '%~f0' -Verb RunAs"
    exit /b
)

findstr /C:"tour-travels.test" %SystemRoot%\System32\drivers\etc\hosts >nul
if %errorLevel% equ 0 (
    echo Hosts entry already exists.
) else (
    >>%SystemRoot%\System32\drivers\etc\hosts echo.
    >>%SystemRoot%\System32\drivers\etc\hosts echo # Laravel Tour and Travels
    >>%SystemRoot%\System32\drivers\etc\hosts echo 127.0.0.1   tour-travels.test www.tour-travels.test
    echo Added tour-travels.test to hosts.
)

echo.
echo Restart Apache in XAMPP Control Panel, then open:
echo   http://tour-travels.test
echo.
pause