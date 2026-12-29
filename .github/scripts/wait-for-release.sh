#!/usr/bin/env bash
# Wait until the live site serves the given commit, then check that it is healthy.
# Dokploy only confirms that it queued the deploy, so this is what proves a release worked.
# Usage: wait-for-release.sh <site url> <commit> [timeout in seconds]
set -euo pipefail

url="$1"
commit="$2"
deadline=$((SECONDS + ${3:-300}))
live=""

while [ "$SECONDS" -lt "$deadline" ]; do
    live="$(curl -fsS --max-time 10 "$url/version.txt?commit=$commit" 2>/dev/null | head -c 64 || true)"
    if [ "$live" = "$commit" ] && curl -fsS --max-time 10 -o /dev/null "$url/up"; then
        echo "Live and healthy: $commit"
        exit 0
    fi
    sleep 5
done

echo "::error::$url is not serving $commit. It returned: '${live:-nothing}'. Check the app's logs in Dokploy."
exit 1
