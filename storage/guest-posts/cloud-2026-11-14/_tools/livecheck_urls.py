import csv, json, subprocess, sys, os
here = os.path.dirname(os.path.abspath(__file__))
rows = list(csv.reader(open(os.path.join(here, '..', 'tracker-rows.csv'), newline='')))
for r in rows[1:]:
    if 'LIVE' in r[11].upper() and r[13].startswith('http'):
        url = r[13].split()[0]
        out = subprocess.run(['python3', '-I', os.path.join(here, 'pageinspect.py'), url, 'vturnu.com'], capture_output=True, text=True, timeout=120).stdout
        try:
            d = json.loads(out)
            links = [(l['href'], l['rel']) for l in d.get('links', []) if 'vturnu.com' in l['href']]
            print(r[2], '|', d['status'][:3], '|', len(links), 'vturnu links', links[:3])
        except Exception:
            print(r[2], '| could not read', url)
