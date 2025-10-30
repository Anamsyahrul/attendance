param(
  [switch]$Apply,
  [switch]$Revert,
  [switch]$Small,
  [switch]$Center,
  [switch]$ShowSeconds,
  [switch]$NeverCombine,
  [switch]$HideClutter
)

$ErrorActionPreference = 'Stop'

function Ensure-Key($Path){ if (-not (Test-Path $Path)) { New-Item -Path $Path -Force | Out-Null } }
function Set-Value($Path,$Name,$Type,[Object]$Value){ Ensure-Key $Path; New-ItemProperty -Path $Path -Name $Name -Value $Value -PropertyType $Type -Force | Out-Null }
function Get-Value($Path,$Name){ try { (Get-ItemProperty -Path $Path -Name $Name -ErrorAction Stop).$Name } catch { $null } }

$backupDir = Join-Path $env:LOCALAPPDATA 'TaskbarTweak'
$backupFile = Join-Path $backupDir 'backup.json'

$items = @(
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize'; Name='SystemUsesLightTheme'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize'; Name='AppsUseLightTheme'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize'; Name='EnableTransparency'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize'; Name='ColorPrevalence'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced'; Name='TaskbarAl'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced'; Name='TaskbarSi'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced'; Name='TaskbarGlomLevel'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced'; Name='ShowSecondsInSystemClock'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced'; Name='ShowTaskViewButton'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced'; Name='TaskbarDa'; Type='DWord' },
  @{ Path='HKCU:Software\Microsoft\Windows\CurrentVersion\Search'; Name='SearchboxTaskbarMode'; Type='DWord' }
)

if ($Revert) {
  if (-not (Test-Path $backupFile)) { Write-Host 'No backup found to revert.' -ForegroundColor Yellow; exit 0 }
  $data = Get-Content -Raw $backupFile | ConvertFrom-Json
  foreach($it in $data){ if ($null -ne $it.Value) { Set-Value $it.Path $it.Name $it.Type $it.Value } }
  Write-Host 'Reverted taskbar settings from backup.' -ForegroundColor Green
}
else {
  # Save backup (first run or overwrite)
  $backup = @()
  foreach($it in $items){
    $backup += @{ Path=$it.Path; Name=$it.Name; Type=$it.Type; Value=(Get-Value $it.Path $it.Name) }
  }
  if (-not (Test-Path $backupDir)) { New-Item -ItemType Directory -Force -Path $backupDir | Out-Null }
  $backup | ConvertTo-Json | Set-Content -Path $backupFile -Encoding UTF8

  # Defaults for a cooler native look
  Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize' 'SystemUsesLightTheme' 'DWord' 0
  Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize' 'AppsUseLightTheme' 'DWord' 0
  Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize' 'EnableTransparency' 'DWord' 1
  Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Themes\Personalize' 'ColorPrevalence' 'DWord' 1

  if ($Center) { Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'TaskbarAl' 'DWord' 1 }
  else { Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'TaskbarAl' 'DWord' 0 }

  if ($Small) { Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'TaskbarSi' 'DWord' 0 }
  else { Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'TaskbarSi' 'DWord' 1 }

  if ($NeverCombine) { Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'TaskbarGlomLevel' 'DWord' 2 }

  if ($ShowSeconds) { Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'ShowSecondsInSystemClock' 'DWord' 1 }

  if ($HideClutter) {
    # Hide Task View button
    Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'ShowTaskViewButton' 'DWord' 0
    # Widgets off (if supported)
    Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Explorer\Advanced' 'TaskbarDa' 'DWord' 0
    # Search to icon (1) or hidden (0). We'll use icon for usability
    Set-Value 'HKCU:Software\Microsoft\Windows\CurrentVersion\Search' 'SearchboxTaskbarMode' 'DWord' 1
  }

  Write-Host 'Applied taskbar tweaks.' -ForegroundColor Green
}

# Restart Explorer to apply
try {
  Stop-Process -Name explorer -Force -ErrorAction SilentlyContinue
  Start-Process explorer.exe
  Write-Host 'Explorer restarted.' -ForegroundColor Cyan
} catch { Write-Host 'Please sign out/in or restart Explorer to apply.' -ForegroundColor Yellow }

