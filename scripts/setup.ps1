$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
function Invoke-Docker {
    & docker @args
    if ($LASTEXITCODE -ne 0) { throw 'Falha em um comando Docker. Confira a saída acima.' }
}
if (-not (Test-Path -LiteralPath '.env')) {
    $environmentText = Get-Content -LiteralPath '.env.example' -Raw
    $secretBytes = [byte[]]::new(32)
    [System.Security.Cryptography.RandomNumberGenerator]::Fill($secretBytes)
    $environmentText = $environmentText.Replace('DB_PASSWORD=', 'DB_PASSWORD=' + [Convert]::ToHexString($secretBytes))
    [IO.File]::WriteAllText((Join-Path $PWD '.env'), $environmentText, [Text.UTF8Encoding]::new($false))
}
Invoke-Docker compose build tools
Invoke-Docker compose run --rm tools composer install --no-interaction
Invoke-Docker compose run --rm tools npm ci
if ((Get-Content -LiteralPath '.env' -Raw) -match '(?m)^APP_KEY=\s*$') {
    Invoke-Docker compose run --rm tools php artisan key:generate
}
Invoke-Docker compose up -d db
Invoke-Docker compose run --rm tools php artisan migrate --seed --force
Invoke-Docker compose run --rm tools npm run build
Invoke-Docker compose run --rm tools php artisan storage:link
Invoke-Docker compose up -d app
Write-Output 'Aplicação disponível em http://localhost:8000. Crie seu administrador com docker compose run --rm tools php artisan app:create-admin.'
