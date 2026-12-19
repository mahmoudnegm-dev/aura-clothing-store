#!/usr/bin/env bash
# Upload files over FTP and verify the byte count, retrying truncated transfers.
# usage: tools/upload.sh <local-path> <remote-path> [...]
set -uo pipefail
HOST="ftpupload.net"
USER_ID="if0_43733480"
PASS="$(cat /tmp/a.pass)"

upload_one() {
  local local_path="$1" remote_path="$2"
  local want got attempt
  want=$(wc -c < "$local_path")
  for attempt in 1 2 3 4; do
    curl -s --max-time 120 -k -T "$local_path" "ftp://$HOST$remote_path" --user "$USER_ID:$PASS" -o /dev/null -w "" || true
    got=$(curl -s --max-time 60 -k "ftp://$HOST$remote_path" --user "$USER_ID:$PASS" | wc -c)
    if [ "$got" = "$want" ]; then
      echo "ok   $remote_path ($got bytes)"
      return 0
    fi
    echo "retry $remote_path (want $want got $got) attempt $attempt"
    sleep 1
  done
  echo "FAIL $remote_path (want $want got $got)"
  return 1
}

fail=0
while [ "$#" -ge 2 ]; do
  upload_one "$1" "$2" || fail=1
  shift 2
done
exit $fail
