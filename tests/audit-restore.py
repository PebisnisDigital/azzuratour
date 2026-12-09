"""Read-only check of the restored, isolated database, never the live service."""
import os,urllib.request as u
assert os.environ['APP_ENV']=='testing'
assert os.environ['DB_DATABASE']=='azzura_restore'
assert os.environ['DB_HOST']=='127.0.0.1'
base='http://127.0.0.1:8080'
for path in ['/','/program','/program/nisfu-syaban','/program/itikaf-tanah-suci','/artikel','/tentang-kami','/kontak','/daftar-affiliate','/admin/login','/duta/masuk']:
    with u.urlopen(base+path,timeout=15) as r:
        assert r.status==200,path
        body=r.read().decode()
        assert body.strip(),path
        if path=='/artikel':
            assert 'Audit article private sentinel' in body,'Published fixture missing after restore'
        if path=='/':
            assert '91204112005570002' in body
        print('RESTORE_HTTP_PASS',path,flush=True)
print('RESTORE_COMPLETE',flush=True)
