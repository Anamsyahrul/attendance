param(
  [string]$Domain = "ujian-bulan2.test",
  [switch]$SSL
)
$ErrorActionPreference = 'Stop'
$docRoot = (Resolve-Path "$PSScriptRoot\..\").Path
& "C:\laragon\usr\bin\site-add.ps1" -Domain $Domain -DocRoot $docRoot -SSL:$SSL

