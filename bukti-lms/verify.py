import urllib.request as u, json,pathlib
links=json.loads(pathlib.Path('/root/.config/lms-k4/links.json').read_text())
base='http://100.102.57.102:8000'
hosts=set()
for i in range(9):
 r=u.urlopen(base,timeout=8)
 body=r.read().decode()
 hosts.add(r.headers['X-Replica-Host'])
 print(r.status,r.headers['X-Replica-Host'])
 for name,url in links.items():
  assert url in body,name
for name,url in links.items():
 r=u.urlopen(url,timeout=12)
 print(name,r.status,name in r.read().decode())
for path in ['/api/health','/api/courses']:
 print(path,json.load(u.urlopen(base+path)).keys())
assert len(hosts)==3
