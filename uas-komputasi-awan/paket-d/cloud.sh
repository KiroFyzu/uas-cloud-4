#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")"
umask 077
d=/root/.config/lms-k4
mkdir -p "$d"
chmod 700 "$d"
docker info >/dev/null
for u in admin dosen_cloud mahasiswa_01; do
  if [[ ! -s "$d/$u" ]]; then openssl rand -hex 24 > "$d/$u"; fi
done
docker compose up -d
occ(){ docker compose exec -T -u www-data cloud php occ "$@"; }
curl --retry 60 --retry-all-errors --retry-delay 3 -fs http://100.102.57.102:8080/status.php >/dev/null
for i in {1..120}; do
  if occ status 2>/dev/null | grep -q 'installed: true'; then break; fi
  sleep 3
done
occ status | grep 'installed: true'
for u in dosen_cloud mahasiswa_01; do
  occ user:info "$u" >/dev/null 2>&1 || OC_PASS="$(cat "$d/$u")" docker compose exec -T -e OC_PASS -u www-data cloud php occ user:add --password-from-env "$u"
done
python3 shares.py
