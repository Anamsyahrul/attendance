param(
  [string]$Name = "Chrome - Dark & Minimal"
)
$ErrorActionPreference = 'Stop'

function Find-ChromePath {
  $paths = @(
    Join-Path $env:ProgramFiles 'Google\Chrome\Application\chrome.exe'),
    (Join-Path ${env:ProgramFiles(x86)} 'Google\Chrome\Application\chrome.exe'),
    (Join-Path $env:LOCALAPPDATA 'Google\Chrome\Application\chrome.exe')
  foreach ($p in $paths) { if (Test-Path $p) { return $p } }
  throw 'Google Chrome not found. Install Chrome first.'
}

$chrome = Find-ChromePath
$desktop = [Environment]::GetFolderPath('Desktop')
$lnkPath = Join-Path $desktop ($Name + '.lnk')

$flags = @(
  '--force-dark-mode',
  '--enable-features=WebUIDarkMode,TabHoverCard,TabHoverCardImages,DownloadBubble,ScrollableTabStrip'
) -join ' '

$wsh = New-Object -ComObject WScript.Shell
$sc = $wsh.CreateShortcut($lnkPath)
$sc.TargetPath = $chrome
$sc.Arguments = $flags
$sc.IconLocation = "$chrome,0"
$sc.Description = 'Chrome with dark UI and enhanced tabs'
$sc.WorkingDirectory = Split-Path $chrome
$sc.Save()

Write-Host "Shortcut created:" -ForegroundColor Green -NoNewline
Write-Host " $lnkPath"

