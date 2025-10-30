param(
  [switch]$Insiders
)
$ErrorActionPreference = 'Stop'

function Set-LineKV {
  param([string]$Path,[string]$Key,[string]$JsonValue)
  if (-not (Test-Path $Path)) {
    New-Item -ItemType Directory -Force -Path (Split-Path $Path) | Out-Null
    $initial = '{' + "`n" + '  "' + $Key + '": ' + $JsonValue + ',' + "`n" + '}'
    Set-Content -Path $Path -Value $initial -Encoding UTF8
    return
  }
  $content = Get-Content -Raw -Encoding UTF8 $Path
  if (-not $content.Trim()) { $content = '{}' }
  if ($content -notmatch '^{') { $content = '{' + $content + '}' }
  $lines = $content -split "`r?`n"
  $pattern = '^(\s*)"' + [regex]::Escape($Key) + '"\s*:\s*.*$'
  $replaced = $false
  for ($i=0; $i -lt $lines.Count; $i++) {
    if ($lines[$i] -match $pattern) {
      $indent = $matches[1]
      $lines[$i] = ($indent + '"' + $Key + '": ' + $JsonValue + ',')
      $replaced = $true
      break
    }
  }
  if (-not $replaced) {
    $idx = ($lines | Select-String -Pattern '^\s*}\s*$' -SimpleMatch | Select-Object -Last 1).LineNumber
    if (-not $idx) { $lines += '}'; $idx = $lines.Count }
    $insert = ('  "' + $Key + '": ' + $JsonValue + ',')
    $before = @()
    $after = @()
    if ($idx -gt 1) { $before = $lines[0..($idx-2)] }
    $after = $lines[($idx-1)..($lines.Count-1)]
    $lines = @($before + $insert + $after)
  }
  Set-Content -Path $Path -Value ($lines -join "`r`n") -Encoding UTF8
}

$base = if ($Insiders) { 'Code - Insiders' } else { 'Code' }
$path = Join-Path $env:APPDATA ("$base\User\settings.json")

$settings = @(
  @{ K='workbench.colorTheme'; V='"Tokyo Night"' },
  @{ K='workbench.preferredDarkColorTheme'; V='"Tokyo Night"' },
  @{ K='workbench.iconTheme'; V='"material-icon-theme"' },
  @{ K='workbench.productIconTheme'; V='"fluent-icons"' },
  @{ K='editor.fontFamily'; V='"Cascadia Code NF, FiraCode Nerd Font, Cascadia Code, Fira Code, Consolas, ''Courier New'', monospace"' },
  @{ K='terminal.integrated.fontFamily'; V='"Cascadia Code NF, FiraCode Nerd Font, Cascadia Code PL, Cascadia Code, Fira Code, Consolas, ''Courier New'', monospace"' }
)

foreach ($s in $settings) { Set-LineKV -Path $path -Key $s.K -JsonValue $s.V }
Write-Host "Updated user settings:" $path -ForegroundColor Green

