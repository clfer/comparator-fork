#!/usr/bin/env bash
# 180 runs: 3 cases x 3 couples x old/new x 10 rounds. Each run is a new PHP process, one at a time.
# Old then new in odd rounds, new then old in even rounds.
set -euo pipefail
out=results.csv
echo 'round,position,couple,case,code,ms,peak_bytes' > "$out"
for round in 1 2 3 4 5 6 7 8 9 10; do
  if (( round % 2 )); then order='old new'; else order='new old'; fi
  for couple in 7.1/8.3 7.1/8.5 main/8.5; do
    for case in small string differ; do
      position=0
      for code in $order; do
        position=$((position + 1))
        result=$("php${couple#*/}" -d memory_limit=-1 bench/case.php "$PWD/lib/${couple%/*}-$code" "$case")
        echo "$round,$position,$couple,$case,$code,${result/ /,}" | tee -a "$out"
      done
    done
  done
done
