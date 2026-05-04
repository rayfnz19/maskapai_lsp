param(
    [string]$AppHost = "127.0.0.1",
    [int]$AppPort = 8001,
    [string]$ViteHost = "127.0.0.1",
    [int]$VitePort = 5174
)

$ErrorActionPreference = "Stop"

$projectRoot = Resolve-Path (Join-Path $PSScriptRoot "..")

Write-Host "Starting Vite on http://$ViteHost`:$VitePort ..."
$viteProcess = Start-Process -FilePath "npm.cmd" `
    -ArgumentList @("run", "dev", "--", "--host", $ViteHost, "--port", $VitePort) `
    -WorkingDirectory $projectRoot `
    -PassThru `
    -WindowStyle Hidden

try {
    Write-Host "Starting Laravel on http://$AppHost`:$AppPort ..."
    & php artisan serve --host=$AppHost --port=$AppPort
}
finally {
    if ($viteProcess -and -not $viteProcess.HasExited) {
        Write-Host "Stopping Vite (PID $($viteProcess.Id)) ..."
        Stop-Process -Id $viteProcess.Id -Force
    }
}
