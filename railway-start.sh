#!/bin/sh
set -eu
PORT="${PORT:-8080}"
# Railway supplies PORT at runtime; make Apache listen on that port.
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
