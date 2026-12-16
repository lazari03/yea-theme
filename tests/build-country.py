"""Run with the unpacked @ip-location-db/dbip-country package directory."""
import csv
import sys
from pathlib import Path

dest = Path(__file__).resolve().parents[1] / 'bundled-plugins/yea-i18n'
for version, width in [(4, 8), (6, 32)]:
    previous = -1
    with open(Path(sys.argv[1]) / f'dbip-country-ipv{version}-num.csv') as source, \
            open(dest / f'country{version}.txt', 'wb') as output:
        for start, end, country in csv.reader(source):
            if country in ('AL', 'DE', 'AT'):
                assert previous < int(start) <= int(end)
                previous = int(end)
                lang = 'sq' if country == 'AL' else 'de'
                output.write(f'{int(start):0{width}x}{int(end):0{width}x}{lang}\n'.encode())
