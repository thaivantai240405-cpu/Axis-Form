# PowerShell Profile Addition for Laravel Development
# Add this to your PowerShell profile file ($PROFILE) to make it permanent

# Function to cleanly start Laravel server
function Start-LaravelDev {
    param(
        [int]$Port = 8000
    )
    
    Write-Host "🔄 Cleaning up old PHP processes..." -ForegroundColor Yellow
    
    # Kill any existing PHP processes
    Get-Process -Name php -ErrorAction SilentlyContinue | Stop-Process -Force
    
    Start-Sleep -Seconds 1
    
    Write-Host "✅ Starting Laravel server on port $Port..." -ForegroundColor Green
    Write-Host "📍 Access at: http://127.0.0.1:$Port" -ForegroundColor Cyan
    Write-Host ""
    
    # Start the server
    & php artisan serve --host=127.0.0.1 --port=$Port --no-reload
}

# Create convenient alias
Set-Alias -Name "serve" -Value Start-LaravelDev -Force -Scope Global

Write-Host "✨ Laravel development helper loaded!" -ForegroundColor Green
Write-Host "📝 Use 'serve' or 'serve -Port 8000' to start the server" -ForegroundColor Cyan
