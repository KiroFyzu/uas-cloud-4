#!/bin/bash
set -euo pipefail
: "${APP_PORT:?}" "${PUBLIC_IP:?}" "${ENV_FILE:?}" "${REPO:?}"
test -r "$ENV_FILE"
test -f "$REPO/Dockerfile"
docker image build -t lms-kampus:v1 "$REPO"
case "$(docker info --format '{{.Swarm.LocalNodeState}}')" in
 inactive) docker swarm init --advertise-addr "${LAN_IP:?}" >/dev/null ;;
 active) ;;
 *) exit 1 ;;
esac
# Image lokal hanya tersedia pada satu node.
test "$(docker node ls -q | wc -l)" -eq 1
docker network create --driver overlay lms-net
docker service create --detach --no-resolve-image --name lms-kampus --network lms-net \
 --replicas 3 --update-parallelism 1 --update-delay 10s --update-order start-first \
 --update-failure-action rollback --publish "published=18081,target=$APP_PORT" \
 --env-file "$ENV_FILE" lms-kampus:v1
for i in {1..60}; do
  running=$(docker service ps --filter desired-state=running --format '{{.CurrentState}}' lms-kampus | awk '$1=="Running"{n++}END{print n+0}')
  if [[ $running == 3 ]]; then break; fi
  sleep 3
done
docker service ps --no-trunc lms-kampus
docker service logs --tail 50 lms-kampus
test "$running" = 3
curl --fail --silent --show-error --max-time 15 -o /dev/null -w 'LMS HTTP %{http_code}\n' "http://$PUBLIC_IP:18081/"
