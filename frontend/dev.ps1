param(
  [Parameter(ValueFromRemainingArguments = $true)]
  [string[]] $NuxtArgs
)

$ErrorActionPreference = 'Stop'

$runtimeRoot = 'D:\laragon\bin\nodejs\node-v24.22.3'
$nodeExecutable = Join-Path $runtimeRoot 'node.exe'
$npmExecutable = Join-Path $runtimeRoot 'npm.cmd'

if (-not (Test-Path -LiteralPath $nodeExecutable -PathType Leaf)) {
  throw "Node.js runtime tidak ditemukan: $nodeExecutable"
}

if (-not (Test-Path -LiteralPath $npmExecutable -PathType Leaf)) {
  throw "npm tidak ditemukan: $npmExecutable"
}

$nodeVersion = (& $nodeExecutable --version).Trim()
if ($nodeVersion -ne 'v24.22.3') {
  throw "Versi Node.js tidak sesuai. Ditemukan $nodeVersion, diperlukan v24.22.3."
}

$previousPath = $env:Path
$telemetryWasSet = Test-Path Env:NUXT_TELEMETRY_DISABLED
$previousTelemetry = $env:NUXT_TELEMETRY_DISABLED
$env:Path = "$runtimeRoot;$env:Path"
$env:NUXT_TELEMETRY_DISABLED = '1'
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path

try {
  Push-Location $projectRoot
  if ($NuxtArgs.Count -gt 0) {
    & $npmExecutable run dev -- @NuxtArgs
  } else {
    & $npmExecutable run dev
  }

  if ($LASTEXITCODE -ne 0) {
    throw "Nuxt dev server berhenti dengan exit code $LASTEXITCODE."
  }
} finally {
  if ((Get-Location).Path -eq $projectRoot) {
    Pop-Location
  }
  $env:Path = $previousPath
  if ($telemetryWasSet) {
    $env:NUXT_TELEMETRY_DISABLED = $previousTelemetry
  } else {
    Remove-Item Env:NUXT_TELEMETRY_DISABLED -ErrorAction SilentlyContinue
  }
}
