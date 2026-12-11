@echo off
rem --host=0.0.0.0 lets the other laptops in the same Wi-Fi reach this service
echo The IP address of this laptop:
ipconfig | findstr /i "IPv4"
echo.
echo Other laptops use: http://THIS-IP:8003
php artisan serve --host=0.0.0.0 --port=8003
