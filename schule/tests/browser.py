from playwright.sync_api import sync_playwright
import uuid,pathlib
import tempfile
d=pathlib.Path(tempfile.mkdtemp(prefix='nba-browser-'))
url='http://127.0.0.1:8000/'
with sync_playwright() as pw:
 b=pw.chromium.launch(channel='msedge',headless=True)
 p=b.new_page(viewport={'width':1360,'height':920})
 p.set_default_timeout(8000)
 def go(page):p.goto(url+page+'.php')
 def click(action):p.locator('button[value="'+action+'"]').first.click()
 def account(action,user):
  go('konto')
  p.fill('[name=name]',user)
  p.fill('[name=password]','Testball123')
  click(action)
 def screenshot(name):p.screenshot(path=d/(name+'.png'))
 # Suche und Conference werden gemeinsam angewendet.
 go('index')
 assert p.locator('.card').count()==30
 screenshot('teams')
 p.fill('#search','chicago')
 assert p.locator('.card:visible').count()==1
 p.select_option('#division','West')
 assert p.locator('.card:visible').count()==0
 # Konto A erfasst Daten, Konto B darf sie nicht sehen.
 user='Coach'+uuid.uuid4().hex[:5]
 account('register',user)
 click('add')
 go('favoriten')
 assert p.locator('.card').count()==1
 p.get_by_text('Details ↗').click()
 p.fill('textarea','Starkes Comeback <Test>')
 click('create')
 go('notizen')
 assert p.locator('.note').inner_text()=='Starkes Comeback <Test>'
 p.locator('summary').click()
 p.locator('textarea').last.fill('Atlanta im vierten Viertel beobachten.')
 click('update')
 assert 'Atlanta im' in p.locator('.note').inner_text()
 screenshot('notes')
 go('tipps')
 p.locator('[name=home]').first.fill('112')
 p.locator('[name=away]').first.fill('108')
 p.locator('[name=away]').first.fill('112')
 click('predict')
 assert 'Sieger' in p.locator('[role=alert]').inner_text()
 p.locator('[name=home]').first.fill('112')
 p.locator('[name=away]').first.fill('108')
 click('predict')
 assert p.locator('[name=home]').first.input_value()=='112'
 click('clear')
 assert not p.locator('[name=home]').first.input_value()
 click('logout')
 account('register',user+'b')
 go('notizen')
 assert not p.locator('.note').count()
 go('favoriten')
 assert not p.locator('.card').count()
 click('logout')
 account('login',user)
 go('notizen')
 assert p.locator('.note').count()==1
 p.on('dialog',lambda dialog:dialog.accept())
 p.locator('summary').click()
 click('delete')
 assert not p.locator('.note').count()
 go('favoriten')
 click('remove')
 assert not p.locator('.card').count()
 # Auf dem Smartphone darf keine Seite horizontal überlaufen.
 p.set_viewport_size({'width':360,'height':800})
 for page in ['index','notizen','favoriten','tipps','konto','tabelle','team.php?id=BOS']:
  p.goto(url+page) if '?' in page else go(page)
  assert p.evaluate('document.documentElement.scrollWidth <= innerWidth'),page
  if page=='index':screenshot('mobile')
 print('Browser checks passed')
 b.close()
