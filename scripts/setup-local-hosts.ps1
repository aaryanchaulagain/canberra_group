# Run this script as Administrator (right-click PowerShell → Run as administrator)
# Maps Canberra Financial Group local domains to 127.0.0.1

$hostsPath = "$env:SystemRoot\System32\drivers\etc\hosts"
$marker = "# Canberra Financial Group local dev"
$entries = @(
    "127.0.0.1 canberragroup.test",
    "127.0.0.1 canberraaccount.canberragroup.test",
    "127.0.0.1 cbrhomeloan.canberragroup.test",
    "127.0.0.1 assetfinance.canberragroup.test",
    "127.0.0.1 cbradvisory.canberragroup.test"
)

try {
    $lines = Get-Content $hostsPath -ErrorAction Stop
    $existing = ($lines -join "`n").ToLowerInvariant()
    $missing = @()

    foreach ($entry in $entries) {
        $hostName = ($entry -split '\s+')[1].ToLowerInvariant()
        if ($existing -notmatch [regex]::Escape($hostName)) {
            $missing += $entry
        }
    }

    if ($missing.Count -eq 0) {
        Write-Host "All local domain entries already exist. Nothing to do." -ForegroundColor Green
        exit 0
    }

    $block = @()
    if ($existing -notmatch [regex]::Escape($marker.ToLowerInvariant())) {
        $block += ""
        $block += $marker
    }
    $block += $missing

    Add-Content -Path $hostsPath -Value ($block -join "`n") -ErrorAction Stop
    Write-Host "Added local domain entries to hosts file:" -ForegroundColor Green
    $missing | ForEach-Object { Write-Host "  $_" }
    Write-Host "`nFlush DNS cache..." -ForegroundColor Yellow
    ipconfig /flushdns | Out-Null
    Write-Host "Done. Open: http://assetfinance.canberragroup.test:8000" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Run PowerShell as Administrator." -ForegroundColor Red
    Write-Host $_.Exception.Message
    exit 1
}
