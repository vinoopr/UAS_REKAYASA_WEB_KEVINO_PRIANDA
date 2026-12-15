#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
PROJECT_DIR=$(pwd)
MYSQL_BASE=/Applications/XAMPP/xamppfiles
MYSQL_SOCKET=/private/tmp/uas_241011750132.sock
if [ ! -x "$MYSQL_BASE/sbin/mysqld" ]; then
  echo "XAMPP tidak ditemukan. Gunakan MySQL Anda sendiri dan sesuaikan .env."
  exit 1
fi
if [ -f .local/mysql.pid ] && kill -0 "$(cat .local/mysql.pid)" 2>/dev/null; then
  echo "Database project sudah berjalan di 127.0.0.1:3307."
  exit 0
fi
mkdir -p .local/mysql
if [ ! -d .local/mysql/mysql ]; then
  "$MYSQL_BASE/bin/mysql_install_db" --no-defaults --basedir="$MYSQL_BASE" --datadir="$PROJECT_DIR/.local/mysql"
fi
nohup "$MYSQL_BASE/sbin/mysqld" --no-defaults --basedir="$MYSQL_BASE" --datadir="$PROJECT_DIR/.local/mysql" --socket="$MYSQL_SOCKET" --pid-file="$PROJECT_DIR/.local/mysql.pid" --log-error="$PROJECT_DIR/.local/mysql.log" --bind-address=127.0.0.1 --port=3307 > .local/mysql-start.log 2>&1 < /dev/null &
ATTEMPTS=0
until "$MYSQL_BASE/bin/mysqladmin" --no-defaults --socket="$MYSQL_SOCKET" --user="$(id -un)" ping >/dev/null 2>&1; do
  ATTEMPTS=$((ATTEMPTS + 1))
  if [ "$ATTEMPTS" -ge 30 ]; then cat .local/mysql.log; exit 1; fi
  sleep 1
done
"$MYSQL_BASE/bin/mysql" --no-defaults --socket="$MYSQL_SOCKET" --user="$(id -un)" <<'SQL'
CREATE DATABASE IF NOT EXISTS db_uas_241011750132 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'uas_admin'@'127.0.0.1' IDENTIFIED BY 'uas_local_241011750132';
GRANT ALL PRIVILEGES ON db_uas_241011750132.* TO 'uas_admin'@'127.0.0.1';
SQL
echo "Database project siap pada 127.0.0.1:3307."
