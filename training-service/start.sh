#!/bin/sh
# --host=0.0.0.0 lets the other laptops in the same Wi-Fi reach this service
echo "Other laptops use: http://<this-ip>:8001  (ipconfig getifaddr en0 shows the IP on Mac)"
php artisan serve --host=0.0.0.0 --port=8001
