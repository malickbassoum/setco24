#!/bin/sh
echo "private key maarch dev" > /var/www/html/MaarchCourrier/custom/maarch_courrier/config/mc_secret.key
chown -R www-data:www-data /var/www/html/MaarchCourrier
runuser -l maarch -c 'cd /var/www/html/MaarchCourrier && composer install'
runuser -l maarch -c 'cd /var/www/html/MaarchCourrier && npm run reload-packages'
cd /var/www/html/MaarchCourrier/custom/maarch_courrier/config/
cp config.json temp
jq -r '.config.debug |= true' temp > config.json
chown www-data:www-data config.json
rm temp

