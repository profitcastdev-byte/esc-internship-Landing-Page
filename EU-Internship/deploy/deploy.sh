#!/usr/bin/env bash
# Push the Study in Europe (Masters & Bachelors) webinar page to the client preview:
#   https://esc.demo.profitcast.com
# Run from Git Bash on this computer (uses the SSH key in ~/.ssh):
#   bash deploy/deploy.sh --setup   first time only: nginx site + HTTPS certificate
#   bash deploy/deploy.sh           upload the page and assets
# Only index.html and assets/ are uploaded, never deploy/ or README.txt.
# The live folder is copied to <folder>.bak-<timestamp> before each upload.
set -euo pipefail

HOST="root@187.127.149.216"
DOMAIN="${DOMAIN:-esc.demo.profitcast.com}"
ROOT="/var/www/$DOMAIN"
SSH="ssh -o BatchMode=yes -o ConnectTimeout=30 $HOST"

cd "$(dirname "$0")/.."

if [ "${1:-}" = "--setup" ]; then
  $SSH "cat > /etc/nginx/sites-available/$DOMAIN" < "deploy/nginx-${DOMAIN%.profitcast.com}.conf"
  $SSH "mkdir -p $ROOT && chown www-data:www-data $ROOT \
    && ln -sf /etc/nginx/sites-available/$DOMAIN /etc/nginx/sites-enabled/$DOMAIN \
    && nginx -t && systemctl reload nginx"
fi

tar -czf - index.html assets | $SSH "set -e
  if [ -n \"\$(ls -A $ROOT 2>/dev/null)\" ]; then cp -a $ROOT $ROOT.bak-\$(date +%Y%m%d-%H%M%S); fi
  find $ROOT -mindepth 1 -delete
  tar -xzf - -C $ROOT
  chown -R www-data:www-data $ROOT
  find $ROOT -type d -exec chmod 755 {} +
  find $ROOT -type f -exec chmod 644 {} +"

if [ "${1:-}" = "--setup" ]; then
  $SSH "certbot --nginx -d $DOMAIN --redirect --non-interactive"
fi

echo "Deployed: https://$DOMAIN"
