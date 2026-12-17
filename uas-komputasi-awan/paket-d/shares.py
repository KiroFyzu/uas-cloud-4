import http.client, base64, json, urllib.parse, pathlib, os, secrets
d = pathlib.Path('/root/.config/lms-k4')
host = '100.102.57.102:8080'
def request(method,path,user='dosen_cloud',body=None,allowed=(200,)):
    c = http.client.HTTPConnection('100.102.57.102',8080,timeout=150)
    headers={'X-Requested-With':'XMLHttpRequest','Host':host,'OCS-APIRequest':'true','Content-Type':'application/octet-stream'}
    if user:
        password=(d/user).read_text().strip() if user in ('dosen_cloud','mahasiswa_01') else ''
        headers['Authorization']='Basic '+base64.b64encode(f'{user}:{password}'.encode()).decode()
    if isinstance(body,dict):
        headers['Content-Type']='application/x-www-form-urlencoded'
        body=urllib.parse.urlencode(body)
    c.request(method,path,body,headers)
    r=c.getresponse()
    data=r.read()
    c.close()
    print(method,r.status)
    if r.status not in allowed: raise RuntimeError(data[:450])
    return data
def ocs(method,query='',body=None):
    result=json.loads(request(method,'/ocs/v2.php/apps/files_sharing/api/v1/shares?format=json'+query,body=body))['ocs']
    if result['meta']['status']!='ok': raise RuntimeError(result['meta']['statuscode'])
    return result['data']
root='/remote.php/dav/files/dosen_cloud/'
module=pathlib.Path('Modul_01.txt').read_bytes()
links={}
for folder,perm in [('Materi_Kuliah',1),('Pengumpulan_Tugas',4)]:
    path=root+folder
    request('MKCOL',path,allowed=(201,405))
    if perm==1:
        request('PUT',path+'/Modul_01.txt',body=module,allowed=(201,204))
    existing=ocs('GET','&path=/'+folder)
    for kind in ((0,3) if perm==1 else (3,)):
        matches=[s for s in existing if int(s['share_type'])==kind and (kind==3 or s['share_with']=='mahasiswa_01')]
        if matches:
            s=matches[0]
        else:
            params=dict(path='/'+folder,shareType=kind,permissions=perm)
            if kind==0: params['shareWith']='mahasiswa_01'
            s=ocs('POST',body=params)
        if (int(s['permissions']) & 15)!=perm: raise RuntimeError('Periksa izin '+folder)
    links[folder]=s['url']
    token=s['token']
    dav='/public.php/dav/files/'+token+'/'
    if perm==1:
        if request('GET',dav+'Modul_01.txt',token)!=module: raise RuntimeError('Isi modul berbeda')
        request('PUT',dav+secrets.token_hex(8),token,b'test',(401,403,405))
    else:
        name=secrets.token_hex(10)+'.txt'
        request('PUT',dav+name,token,b'uji',(201,))
        request('GET',dav+name,token,allowed=(401,403,404,405))
        if request('GET',path+'/'+name)!=b'uji': raise RuntimeError('Isi berbeda')
        request('DELETE',path+'/'+name,allowed=(204,))
    print(folder,'lulus')
(d/'links.json').write_text(json.dumps(links,indent=2))
