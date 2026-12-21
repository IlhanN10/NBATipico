param([string]$Xampp='C:\xampp')
$ErrorActionPreference='Stop'
$php="$Xampp\php\php.exe"
$bin="$Xampp\mysql\bin"
$base=Join-Path $env:LOCALAPPDATA 'NBATipico\Schule'
$data=Join-Path $base 'data'
if (!(Test-Path $php) -or !(Test-Path "$bin\mysql_install_db.exe")) { throw 'XAMPP fehlt. Bitte -Xampp mit dem Installationspfad angeben.' }
foreach ($port in 3317,8000) {
    if (Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue) { throw "Port $port ist bereits belegt." }
}
New-Item -ItemType Directory -Force $base | Out-Null
# Lokale Kennwoerter liegen ausserhalb von Git und Webverzeichnis.
$key=Join-Path $base 'local.json'
if (!(Test-Path $key)) {
    if (Test-Path $data) { throw 'Kennwortdatei fehlt. Bitte aus Sicherung wiederherstellen.' }
    @{admin=[guid]::NewGuid().ToString('N');app=[guid]::NewGuid().ToString('N')} | ConvertTo-Json | Set-Content $key
}
$cfg=Get-Content $key -Raw | ConvertFrom-Json
if (!(Test-Path "$data\mysql")) {
    & "$bin\mysql_install_db.exe" "--datadir=$data" "--password=$($cfg.admin)" --port=3317
    if ($LASTEXITCODE) {throw 'Datenbank konnte nicht eingerichtet werden.'}
}
# Nur die eigene lokale Instanz starten, ohne den XAMPP-Dienst zu veraendern.
$db=Start-Process "$bin\mysqld.exe" -WindowStyle Hidden -PassThru -RedirectStandardError "$base\nba.err" -ArgumentList "--no-defaults --console --basedir=""$Xampp\mysql"" --datadir=""$data"" --bind-address=127.0.0.1 --port=3317"
try {
    $env:MYSQL_PWD=$cfg.admin
    for ($i=0;$i -lt 40;$i++) {
        if ($db.HasExited) {throw "Datenbankstart fehlgeschlagen. Siehe $base\nba.err"}
        & "$bin\mysqladmin.exe" --no-defaults "--host=127.0.0.1" -P3317 -uroot --connect-timeout=1 --silent ping
        if (!$LASTEXITCODE) {break}
        Start-Sleep -Milliseconds 500
    }
    if ($LASTEXITCODE) {throw 'Datenbank antwortet nicht.'}
    $env:MYSQL_PWD=$null
    $env:NBA_ADMIN=$cfg.admin
    $env:NBA_PASSWORD=$cfg.app
    & $php "$PSScriptRoot\schule\setup.php"
    if ($LASTEXITCODE) {throw 'SQL-Einrichtung fehlgeschlagen.'}
    $env:NBA_ADMIN=$null
    Write-Host 'NBA Hub: http://127.0.0.1:8000/  |  Stopp: Strg+C'
    & $php -d display_errors=0 -S 127.0.0.1:8000 -t "$PSScriptRoot\schule\public"
} finally {
    $env:NBA_PASSWORD=$null
    $env:NBA_ADMIN=$null
    if (!$db.HasExited) {
        $env:MYSQL_PWD=$cfg.admin
        & "$bin\mysqladmin.exe" --no-defaults "--host=127.0.0.1" -P3317 -uroot shutdown
        if (!$db.WaitForExit(15000)) { Write-Warning "MariaDB wird noch beendet. Vor Neustart bitte warten." }
    }
    $env:MYSQL_PWD=$null
}

