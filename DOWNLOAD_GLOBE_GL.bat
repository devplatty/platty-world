@echo off
echo Downloading Globe.gl library...
echo.

REM Download using PowerShell
powershell -Command "Invoke-WebRequest -Uri 'https://cdn.jsdelivr.net/npm/globe.gl@2.27.1/dist/globe.gl.min.js' -OutFile 'assets\js\libs\globe.gl.min.js'"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ✅ Globe.gl downloaded successfully!
    echo File saved to: assets\js\libs\globe.gl.min.js
    echo.
    echo You can now test the plugin.
) else (
    echo.
    echo ❌ Download failed. Please download manually:
    echo 1. Go to: https://cdn.jsdelivr.net/npm/globe.gl@2.27.1/dist/globe.gl.min.js
    echo 2. Copy the content
    echo 3. Replace the content in: assets\js\libs\globe.gl.min.js
)

echo.
pause
