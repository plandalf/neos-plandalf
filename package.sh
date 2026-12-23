#!/bin/bash
set -eu
cd "$(dirname "$0")"
mkdir -p dist
rm -f dist/neos-plandalf-1.0.0.zip
zip -q -X -r dist/neos-plandalf-1.0.0.zip Classes Configuration Resources composer.json README.md CHANGELOG.md LICENSE
