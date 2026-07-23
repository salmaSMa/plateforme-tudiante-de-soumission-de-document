@echo off
cd /d "%~dp0"

echo Projet: %cd%
echo Serveur PHP 8 sur http://127.0.0.1:8000
echo.
echo Gardez cette fenetre ouverte pendant le test du projet.
echo Pour arreter le serveur: Ctrl + C
echo.

"C:\php\php.exe" -S 127.0.0.1:8000 -t "%~dp0"
pause
