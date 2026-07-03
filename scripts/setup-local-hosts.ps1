# Run this script as Administrator (right-click PowerShell → Run as administrator)
# Maps Canberra Financial Group local domains to 127.0.0.1

$hostsPath = "$env:SystemRoot\System32\drivers\etc\hosts"
$marker = "# Canberra Financial Group local dev"
$entries = @(
    "127.0.0.1 canberragroup.test",
    "127.0.0.1 canberraaccount.canberragroup.test",
    "127.0.0.1 cbrhomeloan.canberragroup.test",
    "127.0.0.1 cbradvisory.canberragroup.test"
)

$content = Get-Content $hostsPath -Raw -ErrorAction Stop

if ($content -match [regex]::Escape($marker)) {
    Write-Host "Hosts entries already exist. Nothing to do." -ForegroundColor Green
    exit 0
}

$block = "`n$marker`n" + ($entries -join "`n") + "`n"

try {
    Add-Content -Path $hostsPath -Value $block -ErrorAction Stop
    Write-Host "Added local domain entries to hosts file:" -ForegroundColor Green
    $entries | ForEach-Object { Write-Host "  $_" }
    Write-Host "`nFlush DNS cache..." -ForegroundColor Yellow
    ipconfig /flushdns | Out-Null
    Write-Host "Done. Open: http://canberragroup.test:8000" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Run PowerShell as Administrator." -ForegroundColor Red
    Write-Host $_.Exception.Message
    exit 1
}
