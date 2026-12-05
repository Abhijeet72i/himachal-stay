$ErrorActionPreference='Stop'
$root=Split-Path -Parent $MyInvocation.MyCommand.Path
$apache='C:\xampp\apache\bin\httpd.exe'
$router=($root+'\control-center\admin-router-v59.php').Replace('\','/')
$append=($root+'\app\global-assets-append-v35.php').Replace('\','/')
Get-Process httpd -ErrorAction SilentlyContinue|Stop-Process -Force
Start-Sleep -Milliseconds 400
Start-Process -FilePath $apache -ArgumentList @('-c "php_value auto_prepend_file '+$router+'"','-c "php_value auto_append_file '+$append+'"') -WorkingDirectory $root -WindowStyle Hidden
Start-Sleep -Seconds 2