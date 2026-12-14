#!/usr/bin/env bash
set -euo pipefail

# Assemble a document root in an isolated directory using only committed runtime files.
cd "$(git rev-parse --show-toplevel)"
stage=$(mktemp -d)
trap 'rm -rf "$stage"' EXIT
git archive HEAD app public/.htaccess public/index.php public/assets | tar -xf - -C "$stage"
root="$stage/public"
mv "$stage/app" "$root/_app"
printf 'Require all denied\n' > "$root/_app/.htaccess"

# Render the actual package without a web server or a real inbox.
for route in /en/ /en/about-us /en/services/it-infrastructure-support/computer-maintenance /en/privacy-policy; do
    REQUEST_URI="$route" REQUEST_METHOD=GET php -d display_errors=stderr "$root/index.php" > "$stage/page"
    grep -q '<title>.*US Digi Care</title>' "$stage/page"
done
test -w "$stage/storage"
test ! -e "$root/storage"
test ! -e "$root/colors.php"
echo "Hostinger package checks passed."
if [[ ${1:-} != --publish ]]; then exit 0; fi

# Use a separate Git index so the deployment branch never includes the source tree.
source_commit=$(git rev-parse HEAD)
if [[ $(git ls-remote origin refs/heads/main | cut -f1) != "$source_commit" ]]; then
    echo "A newer main commit is available. Skipping this deployment."
    exit 0
fi
parent=()
if [[ -n $(git ls-remote origin refs/heads/hostinger) ]]; then
    git fetch --no-tags origin refs/heads/hostinger
    previous=$(git rev-parse FETCH_HEAD)
    parent=(-p "$previous")
fi
export GIT_INDEX_FILE="$stage/index"
git --work-tree="$root" add --force --all
tree=$(git write-tree)
if [[ -n ${previous:-} && $tree == "$(git rev-parse "$previous^{tree}")" ]]; then
    echo "The website is already up to date."
    exit 0
fi
commit=$(git commit-tree "$tree" "${parent[@]}" -m "Publish US Digi Care $source_commit")
git push origin "$commit:refs/heads/hostinger"
