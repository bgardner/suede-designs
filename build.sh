#!/usr/bin/env bash
# Check every design and package it as dist/{name}.zip, from the last commit.
set -euo pipefail
cd "$(dirname "$0")"

rm -rf dist
mkdir dist

for dir in suede-*/; do
	name=$(basename "$dir")

	# A design without its docs isn't ready to publish yet.
	if [ ! -f "${dir}DESIGN.md" ] || [ ! -f "${dir}SETUP.md" ]; then
		echo "$name: skipped, needs DESIGN.md and SETUP.md"
		continue
	fi

	for header in 'Template: suede' 'Update URI: false' "Text Domain: $name"; do
		grep -qx "$header" "$dir/style.css" || { echo "$name: style.css needs \"$header\"" >&2; exit 1; }
	done

	# The shared AGENTS.md travels in every ZIP, because an agent may only get the ZIP.
	git archive --format=zip --prefix="$name/" --add-file=AGENTS.md --output="dist/$name.zip" "HEAD:$dir"
	echo "dist/$name.zip"
done
