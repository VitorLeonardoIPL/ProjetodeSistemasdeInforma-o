
@echo off
title FrotaGest - Deploy Server

echo =====================================
echo       FrotaGest - Server Deploy
echo =====================================
echo.

echo [1/4] Connecting to server...
ssh grupo-pl-54@172.22.21.231 "cd /var/www/html/servidor && git pull && cd FrotaGest && composer update && php yii migrate"

echo.
echo =====================================
echo       Deploy finished!
echo =====================================
pause

