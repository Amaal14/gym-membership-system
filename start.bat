@echo off
rem starts the 4 services on ONE laptop (for testing). On demo day each student runs start.bat inside her own service folder.
start "Membership 8000" cmd /k "cd membership-service && php artisan serve --host=0.0.0.0 --port=8000"
start "Training 8001"   cmd /k "cd training-service && php artisan serve --host=0.0.0.0 --port=8001"
start "Attendance 8002" cmd /k "cd attendance-service && php artisan serve --host=0.0.0.0 --port=8002"
start "Payments 8003"   cmd /k "cd payments-service && php artisan serve --host=0.0.0.0 --port=8003"
