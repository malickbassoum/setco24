#!/bin/sh
scriptPath='/var/www/html/MaarchCourrier/bin/notification/MaarchCourrierMobileNotificationScript.php'
php $scriptPath -c /var/www/html/MaarchCourrier/config/config.json -n MCM
