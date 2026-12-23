#!/bin/sh
cd "$(dirname "$0")" || exit 1
chmod 775 data && chmod 664 data/db.php data/sessions.php
echo "Done: permissions updated for data/, data/db.php, and data/sessions.php"
