"""
ELLA — saytın statik (PHP-siz) versiyasını yaradır: static/ qovluğu.

Vercel kimi PHP işlətməyən hostinqlər üçündür. Admin paneldə dəyişiklik
etdikdən sonra bu skripti yenidən işlədib static/ qovluğunu GitHub-a göndərin.

İşlətmək (PHP server açıq olmalıdır, məs. Docker ilə 127.0.0.1:8090):
    python tools/export-static.py [http://127.0.0.1:8090]
"""
import io
import json
import os
import sys
import urllib.request

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'static')
BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8090').rstrip('/')
PAGES = ['index', 'kurs-proqramlari', 'salonda-praktika', 'qeydiyyat', 'hekayemiz',
         'mezunlarimiz', 'qalereya', 'salon']
FLAG = '<script>window.ELLA_STATIC=true</script>\n</head>'


def fmt_date(d):
    p = str(d or '').split('-')
    return '%s.%s.%s' % (p[2], p[1], p[0]) if len(p) == 3 else str(d or '')


os.makedirs(OUT, exist_ok=True)
for page in PAGES:
    with urllib.request.urlopen('%s/%s.php' % (BASE, page), timeout=30) as r:
        html = r.read().decode('utf-8')
    for bad in ('Fatal error', 'Warning:', 'Notice:', 'Deprecated:'):
        if bad in html:
            sys.exit('%s.php səhifəsində PHP xətası var: %s' % (page, bad))
    assert html.count('</head>') == 1, page
    html = html.replace('</head>', FLAG, 1)
    io.open(os.path.join(OUT, page + '.html'), 'w', encoding='utf-8', newline='\n').write(html)
    print('ok', page + '.html')

# Sertifikatlar (statik versiyada "Sertifikatı yoxla" bu fayldan işləyir)
raw = io.open(os.path.join(ROOT, 'data', 'certificates.json.php'), encoding='utf-8').read()
certs = json.loads(raw[raw.index('\n') + 1:])
out = [{'code': c.get('code', ''), 'name': c.get('name', ''), 'course': c.get('course', ''),
        'date': fmt_date(c.get('date')), 'img': c.get('image', '') if str(c.get('image', '')).startswith('assets/') else ''}
       for c in certs if c.get('code')]
io.open(os.path.join(OUT, 'certs.json'), 'w', encoding='utf-8', newline='\n').write(json.dumps(out, ensure_ascii=False))
print('ok certs.json (%d)' % len(out))
