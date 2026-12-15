$ErrorActionPreference = "Stop"
if (-not (Get-Command php -ErrorAction SilentlyContinue)) { throw "PHP no está en PATH. Instalá XAMPP/Laragon y agregá su carpeta PHP al PATH." }
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) { throw "Composer no está instalado o no está en PATH." }
if (-not (Get-Command npm -ErrorAction SilentlyContinue)) { throw "Node.js/npm no está instalado o no está en PATH." }
$Project = Join-Path (Get-Location) "nomada-app"
if (Test-Path $Project) { throw "Ya existe la carpeta nomada-app. Renombrala o eliminála antes de reinstalar." }

Write-Host "1/5 - Creando aplicación Laravel 12..." -ForegroundColor Cyan
composer create-project laravel/laravel $Project "^12.0"
if ($LASTEXITCODE -ne 0) { throw "No se pudo crear Laravel." }

Write-Host "2/5 - Copiando la aplicación Nómada..." -ForegroundColor Cyan
$Source = Join-Path (Get-Location) "proyecto"
# Copy-Item (Join-Path $Source "composer-extra.json") (Join-Path $Project "composer-extra.json") -Force

Push-Location $Project
try {
  Write-Host "3/5 - Instalando librerías PHP..." -ForegroundColor Cyan
    composer require laravel/breeze laravel/sanctum spatie/laravel-permission barryvdh/laravel-dompdf
  if ($LASTEXITCODE -ne 0) { throw "Falló Composer al instalar dependencias." }

  Write-Host "4/5 - Configurando autenticación y API..." -ForegroundColor Cyan
  php artisan breeze:install blade --no-interaction
  if ($LASTEXITCODE -ne 0) { throw "Falló la instalación de Breeze." }
  php artisan install:api --no-interaction
  if ($LASTEXITCODE -ne 0) { throw "Falló la configuración de Sanctum." }

  Copy-Item (Join-Path $Source "routes\web.php") ".\routes\web.php" -Force
  Copy-Item (Join-Path $Source "routes\api.php") ".\routes\api.php" -Force
  Copy-Item (Join-Path $Source "app") ".\app" -Recurse -Force
  Copy-Item (Join-Path $Source "resources\views") ".\resources\views" -Recurse -Force
  Copy-Item (Join-Path $Source "database") ".\database" -Recurse -Force
  Copy-Item (Join-Path $Source "bootstrap\app.php") ".\bootstrap\app.php" -Force

  Write-Host "5/5 - Instalando recursos visuales..." -ForegroundColor Cyan
  npm install
  if ($LASTEXITCODE -ne 0) { throw "Falló npm install." }
  Write-Host "Instalación base terminada. Seguí los pasos finales del README.md." -ForegroundColor Green
}
finally { Pop-Location }
