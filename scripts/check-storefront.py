"""Verify the running coursework on a disposable PHP/MySQL instance."""
import http.cookiejar
import json
import re
import time
import urllib.parse
import urllib.request
from urllib.error import URLError

base = 'http://127.0.0.1:8086/'
browser = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

def request(path, fields=None, send_json=False):
    headers = {'Content-Type': 'application/json'} if send_json else {}
    data = (json.dumps(fields) if send_json else urllib.parse.urlencode(fields)).encode() if fields else None
    with browser.open(urllib.request.Request(base + path, data=data, headers=headers), timeout=5) as response:
        return response.read().decode()

for attempt in range(20):
    try:
        products = json.loads(request('api.php?action=products'))['products']
        break
    except URLError:
        if attempt == 19:
            raise
        time.sleep(0.25)

assert len(products) == 12
register = 'account.php?mode=register'
csrf = re.search(r'name="csrf" value="([^"]+)"', request(register))[1]
fields = dict(name='Проверка MySQL', email='mysql-test@example.invalid', password='mysql-demo-password', repeat='mysql-demo-password', csrf=csrf)
assert 'Проверка MySQL' in request(register, fields)
cart = json.loads(request('api.php?action=cart', dict(command='add', id=1, size='M'), True))
assert cart['total'] == 6900
order = json.loads(request('api.php', dict(command='checkout'), True))
assert order['total'] == 6900 and order['reference'] in request('account.php')
print('MySQL: каталог, регистрация, корзина, оформление и история заказов работают.')
