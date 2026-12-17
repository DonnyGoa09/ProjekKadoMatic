$ErrorActionPreference = 'Stop'

$appDirectory = Join-Path $PSScriptRoot 'app'
if (-not (Test-Path -LiteralPath (Join-Path $appDirectory 'artisan'))) {
    throw "Folder aplikasi Laravel tidak ditemukan: $appDirectory"
}

$phpCandidates = [System.Collections.Generic.List[string]]::new()
$phpCommand = Get-Command php.exe -ErrorAction SilentlyContinue
if ($phpCommand) {
    $phpCandidates.Add($phpCommand.Source)
}

$phpCandidates.Add((Join-Path $PSScriptRoot '.tools\php\php.exe'))
$phpCandidates.Add((Join-Path $env:LOCALAPPDATA 'Temp\kadomatic-fresh-tools\php\php.exe'))

$wingetPackageDirectory = Join-Path $env:LOCALAPPDATA 'Microsoft\WinGet\Packages'
if (Test-Path -LiteralPath $wingetPackageDirectory) {
    Get-ChildItem -LiteralPath $wingetPackageDirectory -Directory -Filter 'PHP.PHP.*' -ErrorAction SilentlyContinue |
        ForEach-Object { $phpCandidates.Add((Join-Path $_.FullName 'php.exe')) }
}

$phpPath = $phpCandidates | Where-Object { Test-Path -LiteralPath $_ } | Select-Object -First 1
if (-not $phpPath) {
    throw 'PHP belum ditemukan. Instal PHP 8.4, buka ulang PowerShell, lalu jalankan skrip ini lagi.'
}

$extensionArguments = @()
$driverCheckOutput = & $phpPath -r "exit(extension_loaded('pdo_pgsql') ? 0 : 1);" 2>&1
if ($LASTEXITCODE -ne 0) {
    $extensionDirectory = Join-Path (Split-Path -Parent $phpPath) 'ext'
    $postgresExtension = Join-Path $extensionDirectory 'php_pdo_pgsql.dll'

    if (-not (Test-Path -LiteralPath $postgresExtension)) {
        throw "Ekstensi PostgreSQL PHP tidak ditemukan: $postgresExtension"
    }

    $driverCheckOutput = & $phpPath -d "extension_dir=$extensionDirectory" -d 'extension=php_pdo_pgsql.dll' -r "exit(extension_loaded('pdo_pgsql') ? 0 : 1);" 2>&1
    if ($LASTEXITCODE -ne 0) {
        $driverCheckOutput | ForEach-Object { Write-Host $_ }
        throw 'Ekstensi pdo_pgsql ditemukan, tetapi gagal dimuat. Periksa instalasi PHP dan Visual C++ Runtime.'
    }

    $extensionArguments = @('-d', "extension_dir=$extensionDirectory", '-d', 'extension=php_pdo_pgsql.dll')
}

Write-Host "Menggunakan PHP: $phpPath"
Write-Host 'Driver PostgreSQL aktif. Membuat akun admin...'

Push-Location $appDirectory
try {
    & $phpPath @extensionArguments artisan app:make-admin
    if ($LASTEXITCODE -ne 0) {
        throw 'Pembuatan admin gagal. Periksa pesan error di atas.'
    }
} finally {
    Pop-Location
}
