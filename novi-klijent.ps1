# Pravi child temu za novog klijenta iz šablona (PowerShell verzija novi-klijent.sh, radi bez Git Bash-a).
#
# Upotreba:
#   powershell -ExecutionPolicy Bypass -File .\novi-klijent.ps1 slug "Naziv radnje" [putanja\do\wp-content\themes]
# Primer:
#   powershell -ExecutionPolicy Bypass -File .\novi-klijent.ps1 pekara-zrno "Pekara Zrno" "$HOME\Local Sites\pekara-zrno\app\public\wp-content\themes"
param(
	[Parameter(Mandatory = $true, Position = 0)][string]$Slug,
	[Parameter(Mandatory = $true, Position = 1)][string]$Naziv,
	[Parameter(Position = 2)][string]$Themes
)
$ErrorActionPreference = 'Stop'

if ($Slug -notmatch '^[a-z0-9][a-z0-9-]*$') {
	Write-Error "Slug sme da ima samo mala slova, brojeve i crtice (npr. pekara-zrno)."
}
$Dir    = $PSScriptRoot
$Target = Join-Path $Dir $Slug
if (Test-Path $Target) { Write-Error "Već postoji: $Target" }

Copy-Item -Recurse (Join-Path $Dir '_sablon-klijent') $Target

# Zamena __NAZIV__ i __SLUG__ u svim tekstualnim fajlovima; UTF-8 bez BOM-a i LF krajevi redova ostaju.
$utf8 = New-Object System.Text.UTF8Encoding $false
Get-ChildItem $Target -Recurse -File | Where-Object { $_.Extension -in '.php', '.css', '.js', '.md', '.txt', '.json' } | ForEach-Object {
	$text = [System.IO.File]::ReadAllText($_.FullName, $utf8)
	$new  = $text.Replace('__NAZIV__', $Naziv).Replace('__SLUG__', $Slug)
	if ($new -ne $text) { [System.IO.File]::WriteAllText($_.FullName, $new, $utf8) }
}
Write-Host "Napravljeno: $Target"

if ($Themes) {
	if (-not (Test-Path $Themes)) { Write-Error "Ne postoji folder sa temama: $Themes" }
	Copy-Item -Recurse -Force (Join-Path $Dir 'lokal') $Themes
	Copy-Item -Recurse -Force $Target $Themes
	Write-Host "Kopirano u $Themes (lokal + $Slug). Aktiviraj temu '$Naziv' u Izgled > Teme."
}
