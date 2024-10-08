#!/bin/sh
echo "private key maarch dev" > /var/www/html/MaarchCourrier/custom/maarch_courrier/config/mc_secret.key
chown -R www-data:www-data /var/www/html/MaarchCourrier
cd /var/www/html/MaarchCourrier/custom/maarch_courrier/config/
cp config.json temp
jq -r '.config.debug |= true' temp > config.json
chown www-data:www-data config.json
rm temp
find /var/www/html/MaarchCourrier -type d -exec chmod 770 {} +
find /var/www/html/MaarchCourrier -type f -exec chmod 660 {} +
chmod 770 /opt/maarch/docservers
runuser -l maarch -c 'cd /var/www/html/MaarchCourrier && composer install'
runuser -l maarch -c 'cd /var/www/html/MaarchCourrier && npm run reload-packages'
