@echo off
REM Install Composer dependencies for Mini Inventory (XAMPP)
set PHP=C:\xampp\php\php.exe
set PROJECT=%~dp0

if not exist "%PHP%" (
    echo ERROR: XAMPP PHP not found at %PHP%
    echo Edit install-deps.bat and set PHP to your php.exe path.
    exit /b 1
)

cd /d "%PROJECT%"

if not exist "composer.phar" (
    echo Downloading Composer...
    "%PHP%" -r "copy('https://getcomposer.org/download/latest-stable/composer.phar', 'composer.phar');"
)

echo Checking PHP extensions...
"%PHP%" -r "foreach (['intl','zip','mbstring','mysqli'] as $e) { if (!extension_loaded($e)) { echo \"Missing ext-$e - enable it in php.ini\n\"; exit(1); } } echo \"Extensions OK\n\";"

echo Running composer install...
"%PHP%" composer.phar install --no-interaction
if errorlevel 1 exit /b 1

if not exist "vendor\codeigniter4\framework\system\Boot.php" (
    echo ERROR: vendor folder incomplete. Fix composer errors above.
    exit /b 1
)

echo.
echo Success! Next steps:
echo   copy env .env
echo   edit .env ^(database + jwt.secret^)
echo   %PHP% spark migrate
echo   %PHP% spark db:seed DatabaseSeeder
echo   %PHP% spark serve
