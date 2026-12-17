@echo off
setlocal EnableExtensions DisableDelayedExpansion
title KadoMatic - Server Lokal

pushd "%~dp0app" || goto :missing_app
set "KADO_URL=http://127.0.0.1:8765"
set "KADO_PHP="

rem Prefer a project-local runtime, then the portable runtime used during setup.
if exist "%~dp0.tools\php\php.exe" set "KADO_PHP=%~dp0.tools\php\php.exe"
if not defined KADO_PHP if exist "%LOCALAPPDATA%\Temp\kadomatic-fresh-tools\php\php.exe" set "KADO_PHP=%LOCALAPPDATA%\Temp\kadomatic-fresh-tools\php\php.exe"
if not defined KADO_PHP if exist "%TEMP%\kadomatic-fresh-tools\php\php.exe" set "KADO_PHP=%TEMP%\kadomatic-fresh-tools\php\php.exe"
if not defined KADO_PHP if exist "%~dp0..\KadoMaticV2\.tools\php\php.exe" set "KADO_PHP=%~dp0..\KadoMaticV2\.tools\php\php.exe"
if not defined KADO_PHP (
    where php.exe >nul 2>&1 && set "KADO_PHP=php.exe"
)
if not defined KADO_PHP (
    echo PHP belum ditemukan.
    goto :setup
)

for %%F in ("artisan" ".env" "vendor\autoload.php" "public\build\manifest.json") do if not exist "%%~F" (
    echo File belum tersedia: %%~F
    goto :setup
)

rem Load the PostgreSQL driver when this project is configured for Supabase.
set "KADO_PHP_ARGS="
findstr /I /R /C:"^DB_CONNECTION=pgsql$" ".env" >nul 2>&1
if not errorlevel 1 (
    "%KADO_PHP%" -r "exit(extension_loaded('pdo_pgsql') ? 0 : 1);" >nul 2>&1
    if errorlevel 1 (
        "%KADO_PHP%" -d extension=php_pdo_pgsql.dll -r "exit(extension_loaded('pdo_pgsql') ? 0 : 1);" >nul 2>&1
        if errorlevel 1 (
            echo Driver PostgreSQL PHP tidak tersedia. Periksa ekstensi pdo_pgsql.
            goto :setup
        )
        set "KADO_PHP_ARGS=-d extension=php_pdo_pgsql.dll"
    )
)

rem Reuse the local server when a previous launch is still running.
powershell.exe -NoProfile -NonInteractive -Command "try { if ((Invoke-WebRequest -UseBasicParsing -Uri ($env:KADO_URL + '/up') -TimeoutSec 2).StatusCode -eq 200) { exit 0 } } catch {} exit 1" >nul 2>&1
if not errorlevel 1 (
    echo Server sudah berjalan di %KADO_URL%
    start "" "%KADO_URL%"
    popd
    exit /b 0
)

echo Menjalankan KadoMatic di %KADO_URL%
echo Tutup jendela ini atau tekan Ctrl+C untuk menghentikan server.
echo.

rem Open the browser after Laravel starts answering health checks.
start "" /b powershell.exe -NoProfile -NonInteractive -WindowStyle Hidden -Command "for ($i = 0; $i -lt 15; $i++) { try { if ((Invoke-WebRequest -UseBasicParsing -Uri ($env:KADO_URL + '/up') -TimeoutSec 1).StatusCode -eq 200) { Start-Process $env:KADO_URL; exit 0 } } catch {} Start-Sleep -Milliseconds 400 }"
pushd public || goto :missing_public
"%KADO_PHP%" %KADO_PHP_ARGS% -S 127.0.0.1:8765 -t . "%~dp0app\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"
if errorlevel 1 (
    echo.
    echo Server tidak berhasil dijalankan. Periksa pesan di atas.
    pause
    popd
    popd
    exit /b 1
)

popd
popd
exit /b 0

:setup
echo Ikuti petunjuk setup di "%~dp0README.md".
pause
popd
exit /b 1

:missing_app
echo Folder aplikasi tidak ditemukan di "%~dp0app".
pause
exit /b 1

:missing_public
echo Folder publik tidak ditemukan di "%~dp0app\public".
pause
popd
exit /b 1

