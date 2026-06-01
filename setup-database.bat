@echo off
REM Create database and run migrations (XAMPP)
set PHP=C:\xampp\php\php.exe
set MYSQL=C:\xampp\mysql\bin\mysql.exe
set PROJECT=%~dp0

cd /d "%PROJECT%"

if not exist "%MYSQL%" (
    echo ERROR: MySQL not found at %MYSQL%
    echo Create the database manually in phpMyAdmin:
    echo   CREATE DATABASE mininventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    exit /b 1
)

echo Creating database mininventory...
"%MYSQL%" -u root -e "CREATE DATABASE IF NOT EXISTS mininventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 (
    echo If root has a password, run:
    echo   "%MYSQL%" -u root -p -e "CREATE DATABASE IF NOT EXISTS mininventory ..."
    exit /b 1
)

echo Running migrations...
"%PHP%" spark migrate
if errorlevel 1 exit /b 1

echo Seeding demo data...
"%PHP%" spark db:seed DatabaseSeeder

echo.
echo Database ready.
