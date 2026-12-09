param(
	[string]$Version = ""
)

$ErrorActionPreference = "Stop"

$ThemeDir = Split-Path -Parent $PSScriptRoot
Push-Location $ThemeDir

try {
	if ([string]::IsNullOrWhiteSpace($Version)) {
		$VersionLine = Select-String -Path "style.css" -Pattern "^Version:\s*(.+)$" | Select-Object -First 1
		if ($VersionLine) {
			$Version = $VersionLine.Matches.Groups[1].Value.Trim()
		} else {
			$Version = "1.0.0"
		}
	}

	$ThemeSlug = "firman-dev"
	$DistDir = "dist"
	$StageDir = Join-Path $DistDir $ThemeSlug
	$ZipFile = Join-Path $DistDir "$ThemeSlug-v$Version.zip"

	if (Test-Path $StageDir) { Remove-Item $StageDir -Recurse -Force }
	if (Test-Path $ZipFile) { Remove-Item $ZipFile -Force }
	New-Item -ItemType Directory -Path $StageDir -Force | Out-Null

	$Exclude = @(
		".git",
		".github",
		".gitignore",
		".editorconfig",
		".vscode",
		".idea",
		".DS_Store",
		"Thumbs.db",
		"dist",
		"scripts",
		"node_modules",
		"vendor"
	)

	Get-ChildItem -Path . -Force | Where-Object {
		($Exclude -notcontains $_.Name) -and ($_.Extension -notin @(".log", ".zip"))
	} | ForEach-Object {
		Copy-Item -Path $_.FullName -Destination $StageDir -Recurse -Force
	}

	Compress-Archive -Path $StageDir -DestinationPath $ZipFile -Force
	Remove-Item $StageDir -Recurse -Force

	Write-Host "WordPress Theme release ready to install: $ZipFile" -ForegroundColor Green
} finally {
	Pop-Location
}
