param(
  [string]$Name = "ujian_bulan2",
  [string]$User,
  [string]$Pass
)
$ErrorActionPreference = 'Stop'
& "C:\laragon\usr\bin\db-create.ps1" -Name $Name -User $User -Pass $Pass

