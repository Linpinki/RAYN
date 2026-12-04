"""Export the public RAYN storefront for GitHub Pages from a fresh PHP instance."""
import argparse
from html import escape, unescape
import json
from pathlib import Path
import re
import shutil
import time
from urllib.parse import parse_qs, urlsplit
from urllib.request import urlopen
from urllib.error import URLError

root = Path(__file__).resolve().parents[1]
readme = 'https://github.com/Linpinki/RAYN#запуск'
parser = argparse.ArgumentParser()
parser.add_argument('source_url')
parser.add_argument('destination', type=Path)
args = parser.parse_args()
destination = args.destination

def fetch(path):
    for attempt in range(20):
        try:
            with urlopen(args.source_url.rstrip('/') + '/' + path, timeout=5) as response:
                return response.read().decode('utf-8')
        except URLError:
            if attempt == 19:
                raise
            time.sleep(.25)

def static_href(match):
    url = urlsplit(unescape(match.group(1)))
    if url.scheme or url.netloc or url.path not in ('', 'index.php', 'account.php'):
        return match.group(0)
    if not url.path and not url.query:
        return match.group(0)
    query = parse_qs(url.query)
    page = query.get('page', ['home'])[0]
    routes = {
        'home': 'index.html', 'catalog': 'catalog.html', 'about': 'about.html', 'lookbook': 'lookbook.html',
        'product': 'product-' + query.get('id', ['1'])[0] + '.html',
    }
    value = readme if url.path == 'account.php' or page == 'cart' else routes[page]
    if page == 'catalog' and 'favorites' in query:
        value += '?favorites=1'
    if url.fragment:
        value += '#' + url.fragment
    return 'href="' + escape(value, quote=True) + '"'

def render(path, title):
    html = re.sub(r'href="([^"]*)"', static_href, fetch(path))
    html = html.replace('<title>RAYN — новая форма повседневного</title>', '<title>' + escape(title) + '</title>')
    html = re.sub(
        r'(<body\b[^>]*>)',
        r'\1<div class="preview-strip"><span>Учебная витрина RAYN</span>'
        '<a href="' + readme + '">Корзина и вход в PHP-версии ↗</a></div>',
        html, count=1)
    html = re.sub(r'\s+data-account-open\s+aria-haspopup="dialog"', '', html)
    html = re.sub(r'aria-label="Личный кабинет"', 'aria-label="Как запустить личный кабинет"', html)
    html = re.sub(r'aria-label="Корзина"', 'aria-label="Как запустить корзину"', html)
    html = re.sub(
        r'<dialog class="rayn-dialog account-dialog"[^>]*>.*?</dialog>\s*', '', html, flags=re.S)
    html = re.sub(
        r'<button class="purchase" type="button">Добавить в корзину</button>',
        '<a class="purchase preview-launch" href="' + readme + '">Запустить магазин</a>', html)
    html = html.replace('</head>', '<link href="assets/css/preview.css" rel="stylesheet">\n</head>')
    return html

products = json.loads(fetch('api.php?action=products'))
assert len(products['products']) == 12
destination.mkdir(parents=True, exist_ok=True)
shutil.copytree(root/'rayn-store/assets', destination/'assets', dirs_exist_ok=True)
(destination/'products.json').write_text(json.dumps(products, ensure_ascii=False), encoding='utf-8')
for name, path, title in [
    ('index', '', 'RAYN — новая форма повседневного'),
    ('catalog', '?page=catalog', 'Каталог — RAYN'),
    ('about', '?page=about', 'О бренде — RAYN'),
    ('lookbook', '?page=lookbook', 'Lookbook — RAYN'),
    *((f'product-{p["id"]}', f'?page=product&id={p["id"]}', p['name']+' — RAYN') for p in products['products']),
]:
    (destination/(name+'.html')).write_text(render(path,title),encoding='utf-8')

script = destination/'assets/js/app.js'
js = script.read_text(encoding='utf-8')
changes = [
    ("$.getJSON(api, {action: 'products'})", "$.getJSON('products.json')"),
    ("  loadCart();\n  $('#sort-products')", "  $('#sort-products')"),
    ('index.php?page=product&amp;id=${product.id}', 'product-${product.id}.html'),
    ("location.href='index.php?page=product&id='+encodeURIComponent(id);", "location.href='product-'+encodeURIComponent(id)+'.html';"),
    ('>В корзину</button>', '>Смотреть товар</button>'),
]
for old, new in changes:
    assert js.count(old) == 1, old
    js = js.replace(old, new)
script.write_text(js,encoding='utf-8')
(destination/'assets/css/preview.css').write_text("""
.preview-strip { position: relative; z-index: 31; padding: 8px 5.85%; display: flex;
  justify-content: space-between; gap: 8px; flex-wrap: wrap; background: #222; color: #fff;
  font-size: clamp(11px, 1.1vw, 14px); }
.preview-strip a { color: #fff; text-decoration: underline; text-underline-offset: 3px; }
.preview-launch { display: flex !important; justify-content: center; align-items: center; }
.preview-launch:hover { background: #353535; color: #fff; }
""",encoding='utf-8')
(destination/'.nojekyll').touch()
print('Экспортировано 16 страниц и 12 товаров.')
