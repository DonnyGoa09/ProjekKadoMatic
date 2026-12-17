$phpCommand = Get-Command php -ErrorAction SilentlyContinue
$portablePhp = Join-Path $env:TEMP 'kadomatic-fresh-tools/php/php.exe'
$phpPath = if ($phpCommand) { $phpCommand.Source } else { $portablePhp }

if (-not (Test-Path -LiteralPath $phpPath)) {
    throw 'PHP belum tersedia. Ikuti panduan setup di README.md.'
}

Push-Location (Join-Path $PSScriptRoot 'app')
try {
    & $phpPath artisan serve --host=127.0.0.1 --port=8765
} finally {
    Pop-Location
}
