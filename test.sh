#!/bin/bash
set -eu
cd "$(dirname "$0")"
composer validate --strict
for f in Classes/*.php; do php84 -l "$f"; done
php84 tests/run.php
