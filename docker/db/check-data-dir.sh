#!/bin/sh
set -eu

case "${1:-mysqld}" in
    mysqld|-*)
        if [ -f /var/lib/mysql/mysql/user.frm ]; then
            echo 'Legacy MySQL data directory detected. Export it with MySQL 5.7 and restore into a new volume before starting MySQL 8.4. See README.md.' >&2
            exit 1
        fi
        ;;
esac

exec /usr/local/bin/docker-entrypoint.sh "$@"
