@echo off
cd /d C:\xampp
start "" "C:\xampp\xampp-control.exe"
timeout /t 5
start "" "C:\xampp\apache\bin\httpd.exe"
start "" "C:\xampp\mysql\bin\mysqld.exe"
exit
