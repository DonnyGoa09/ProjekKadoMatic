$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$envPath = Join-Path $projectRoot 'app\.env'
$examplePath = Join-Path $projectRoot 'app\.env.example'

if (-not (Test-Path -LiteralPath $envPath)) {
    Copy-Item -LiteralPath $examplePath -Destination $envPath
    Write-Host 'File app\.env dibuat dari template. Jalankan php artisan key:generate jika APP_KEY masih kosong.'
}

Write-Host 'Salin URI Session Pooler port 5432 dari Supabase. Biarkan placeholder password apa adanya.'
$uriTemplate = (Read-Host 'Supabase Session Pooler URI').Trim()
$placeholder = [regex]::Match($uriTemplate, '\[YOUR-(?:DATABASE-)?PASSWORD\]', [System.Text.RegularExpressions.RegexOptions]::IgnoreCase)

if (-not $placeholder.Success) {
    throw 'URI harus berisi placeholder [YOUR-PASSWORD] atau [YOUR-DATABASE-PASSWORD]. Salin URI dari Supabase tanpa mengubahnya.'
}

if ($uriTemplate.Contains("`r") -or $uriTemplate.Contains("`n") -or $uriTemplate.Contains('"')) {
    throw 'Tempel satu baris URI mentah tanpa tanda kutip.'
}

$validationUrl = $uriTemplate.Replace($placeholder.Value, 'placeholderpassword')
$parsedUrl = [Uri] $validationUrl
if ($parsedUrl.Scheme -notin @('postgres', 'postgresql') -or
    -not $parsedUrl.Host.EndsWith('.pooler.supabase.com', [StringComparison]::OrdinalIgnoreCase) -or
    $parsedUrl.Port -ne 5432 -or $parsedUrl.AbsolutePath -ne '/postgres' -or
    $parsedUrl.UserInfo -notmatch '^postgres\.[^:]+:.+') {
    throw 'URI harus berupa Session Pooler Supabase: host berakhiran .pooler.supabase.com, port 5432, dan database /postgres.'
}

$securePassword = Read-Host 'Password database Supabase (input tersembunyi)' -AsSecureString
$passwordPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($securePassword)

try {
    $databasePassword = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($passwordPointer)
    if ([string]::IsNullOrWhiteSpace($databasePassword)) {
        throw 'Password database tidak boleh kosong.'
    }

    $encodedPassword = [Uri]::EscapeDataString($databasePassword)
    $databaseUrl = $uriTemplate.Replace($placeholder.Value, $encodedPassword)
    $lines = [System.Collections.Generic.List[string]]::new()
    [System.IO.File]::ReadAllLines($envPath) | ForEach-Object { $lines.Add($_) }
    $settings = [ordered]@{
        DB_CONNECTION = 'pgsql'
        DB_SCHEMA = 'kadomatic'
        DB_SSLMODE = 'require'
        DB_URL = $databaseUrl
    }

    foreach ($key in $settings.Keys) {
        $lineIndex = -1
        for ($i = 0; $i -lt $lines.Count; $i++) {
            if ($lines[$i] -match "^$key=") { $lineIndex = $i; break }
        }
        $settingLine = "$key=$($settings[$key])"
        if ($lineIndex -ge 0) { $lines[$lineIndex] = $settingLine } else { $lines.Add($settingLine) }
    }

    [System.IO.File]::WriteAllLines($envPath, $lines, [System.Text.UTF8Encoding]::new($false))
    Write-Host 'Koneksi Supabase disimpan di app\.env. URI dan password tidak dicetak.'
    Write-Host 'Lanjutkan dengan php artisan config:clear, migrate --seed, dan app:make-admin.'
}
finally {
    if ($passwordPointer -ne [IntPtr]::Zero) { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($passwordPointer) }
    $databasePassword = $null
    $encodedPassword = $null
    $databaseUrl = $null
    $securePassword.Dispose()
}
