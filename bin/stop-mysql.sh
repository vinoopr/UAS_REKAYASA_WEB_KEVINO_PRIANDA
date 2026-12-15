#!/bin/sh
set -eu
/Applications/XAMPP/xamppfiles/bin/mysqladmin --no-defaults --socket=/private/tmp/uas_241011750132.sock --user="$(id -un)" shutdown
