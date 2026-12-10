$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
function Invoke-Docker {
    & docker @args
    if ($LASTEXITCODE -ne 0) { throw 'Falha em um comando Docker. Confira a saída acima.' }
}
if (-not (Test-Path -LiteralPath '.env')) {
    Copy-Item -LiteralPath '.env.example' -Destination '.env'
}
Invoke-Docker compose build tools
Invoke-Docker compose run --rm tools composer install --no-interaction
Invoke-Docker compose run --rm tools npm ci
if ((Get-Content -LiteralPath '.env' -Raw) -match '(?m)^APP_KEY=\s*$') {
    Invoke-Docker compose run --rm tools php artisan key:generate
}
Invoke-Docker compose run --rm tools npm run build
Invoke-Docker compose up -d app
Write-Output 'Aplicação disponível em http://localhost:8000. O conteúdo editorial fica em resources/content.'
