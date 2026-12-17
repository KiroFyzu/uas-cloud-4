#!/bin/bash
set -eu
cd /root/cc-2026
export APP_PORT=8000 APP_URL=http://100.102.57.102:8000 NEXTCLOUD_URL=http://100.102.57.102:8080
get_link(){ python3 -c 'import json,sys; print(json.load(open("/root/.config/lms-k4/links.json"))[sys.argv[1]])' "$1"; }
NEXTCLOUD_MATERI_URL=$(get_link Materi_Kuliah)
NEXTCLOUD_TUGAS_URL=$(get_link Pengumpulan_Tugas)
export NEXTCLOUD_MATERI_URL NEXTCLOUD_TUGAS_URL
docker stack deploy --resolve-image never -c docker-stack.yml lms-stack
