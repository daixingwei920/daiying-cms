"""Native loopback CMS developer multipart and independent FPM ingress regression.
No official market contact; receiver is an isolated receipt fixture, not a review.
Requires Mac Apache/PHP-FPM already installed. No signing, external calls or site changes.
"""
import argparse, concurrent.futures, hashlib, html, json, os, re, shutil, socket, subprocess, tempfile, time, zipfile
from pathlib import Path

ap=argparse.ArgumentParser(); ap.add_argument('--output',type=Path,required=True); ap.add_argument('--php',default='/opt/homebrew/opt/php@8.5/bin/php'); ap.add_argument('--fpm',default='/opt/homebrew/opt/php@8.5/sbin/php-fpm'); ap.add_argument('--slow',action='store_true'); ap.add_argument('--scoped-smoke',action='store_true'); a=ap.parse_args(); out=a.output.resolve(); out.mkdir(parents=True,exist_ok=True)
source=Path(__file__).resolve().parents[1]; checks=[]
def check(v,label):
    if not v: raise AssertionError(label)
    checks.append(label); print('PASS',label,flush=True)
def freeport():
    with socket.socket() as s: s.bind(('127.0.0.1',0)); return s.getsockname()[1]
def wait_ready(port,proc):
    for _ in range(100):
        if proc.poll() is not None: raise RuntimeError('server exited')
        try:
            with socket.create_connection(('127.0.0.1',port),timeout=.1): return
        except OSError: time.sleep(.1)
    raise RuntimeError('server not ready')
with tempfile.TemporaryDirectory(prefix='cms-intake-',dir='/tmp') as td:
    d=Path(td).resolve(); site=d/'site'; site.mkdir(); children=[]; handles=[]
    def start(cmd,name):
        f=open(d/(name+'.log'),'wb'); handles.append(f); p=subprocess.Popen(cmd,stdout=f,stderr=subprocess.STDOUT); children.append(p); return p
    try:
        with tempfile.TemporaryFile() as z:
            subprocess.run(['git','archive','HEAD'],cwd=source,stdout=z,check=True); z.seek(0); subprocess.run(['tar','-xf','-','-C',str(site)],stdin=z,check=True)
        for path in ('system/core/Http/Request.php','system/core-manifest.json'): shutil.copyfile(source/path,site/path)
        for n in ('sessions','ordinarytmp','intaketmp','receivertmp'): (d/n).mkdir(mode=0o700)
        receiver=freeport(); port=freeport(); base=f'http://127.0.0.1:{port}'; remote=f'http://127.0.0.1:{receiver}'
        init=r'''
$root=$argv[1]; require $root.'/system/core/Bootstrap/autoload.php';
$config=require $root.'/config/app.example.php'; $config['app']['secure_cookies']=false; $config['site']['url']=$argv[2];
$config['database']=['dsn'=>'sqlite:'.$root.'/storage/fixture.sqlite']; $config['security']['encryption_key']=bin2hex(random_bytes(32));
$config['market']['server_url']=$argv[3]; $config['review']['server_url']=$argv[3]; $config['review']['max_zip_bytes']=500000000; $config['review']['api_token']='isolated-fixture-token'; $config['updates']['server_url']=$argv[3]; $config['ai']['enabled']=false;
file_put_contents($root.'/config/app.php', "<?php\nreturn ".var_export($config,true).";\n"); chmod($root.'/config/app.php',0600);
$settings=Cms\Core\Config\Settings::fromArray($config); $pdo=Cms\Core\Database\ConnectionFactory::make($settings);
$files=glob($root.'/system/migrations/*.php');sort($files,SORT_STRING); (new Cms\Core\Migration\MigrationRunner($pdo,array_map(static fn($f)=>require $f,$files)))->run();
(new Cms\Core\Auth\AdminAuthenticator($pdo))->createAdmin('fixture@example.invalid','Isolated-ui-only!','Fixture'); file_put_contents($root.'/storage/installed.lock','ISOLATED TEST ONLY');
echo json_encode((new Cms\Core\Recovery\IntegrityChecker())->check($root));
'''
        check(json.loads(subprocess.check_output([a.php,'-r',init,str(site),base,remote],text=True))['status']=='ok','candidate manifest integrity')
        (site/'public'/'capture-fixture.php').write_text(r'''<?php require dirname(__DIR__).'/system/core/Bootstrap/autoload.php';
$r=Cms\Core\Http\Request::capture(); header('Content-Type: application/json'); echo json_encode(['body'=>$r->body,'raw'=>base64_encode($r->rawBody()),'file'=>isset($_FILES['package'])?['error'=>$_FILES['package']['error'],'size'=>$_FILES['package']['size']]:null]);''')
        recv=d/'mock.php'; recv.write_text(r'''<?php
header('Content-Type: application/json'); $p=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if ($_SERVER['REQUEST_METHOD']==='POST' && $p==='/api/v1/review/submissions') {
$f=$_FILES['package']??[]; if (($_SERVER['HTTP_AUTHORIZATION']??'')!=='Bearer isolated-fixture-token'||($f['error']??1)!==UPLOAD_ERR_OK||$f['size']>500000000){http_response_code(422);echo '{}';return;}
$id='sub_fixture_'.str_replace('.','',$_POST['version']); $r=['submission_id'=>$id,'status'=>'MANUAL_REVIEW','size'=>$f['size'],'sha'=>hash_file('sha256',$f['tmp_name']),'version'=>$_POST['version'],'product_id'=>$_POST['product_id'],'peak'=>memory_get_peak_usage(true)];
file_put_contents(__DIR__.'/receipts.jsonl',json_encode($r)."\n",FILE_APPEND|LOCK_EX);http_response_code(201);echo json_encode($r); return;}
if (str_starts_with($p,'/api/v1/review/submissions/')) { echo json_encode(['status'=>'MANUAL_REVIEW','static_report'=>['status'=>'NOT_RUN'],'ai_report'=>['status'=>'NOT_RUN']]); return; }
http_response_code(404);echo '{}';''')
        rp=start([a.php,'-d','memory_limit=128M','-d','post_max_size=520M','-d','upload_max_filesize=500M','-d',f'upload_tmp_dir={d}/receivertmp','-S',f'127.0.0.1:{receiver}',str(recv)],'receiver'); wait_ready(receiver,rp)
        for n,timeout in [('ordinary',100),('intake',1800)]:
            cfg=d/(n+'.conf'); cfg.write_text(f'''[global]\npid={d}/{n}.pid\nerror_log={d}/{n}-error.log\ndaemonize=no\n[{n}]\nlisten={d}/{n}.sock\nlisten.backlog=2\npm=static\npm.max_children=1\nrequest_terminate_timeout={timeout}s\naccess.log={d}/{n}-access.log\naccess.format="%m %{{REQUEST_URI}}e %s %p %d %M"\nphp_admin_value[upload_tmp_dir]={d}/{n}tmp\nphp_admin_value[upload_max_filesize]=500M\nphp_admin_value[post_max_size]=520M\nphp_admin_value[memory_limit]=128M\nphp_admin_value[max_input_time]={900 if n=='intake' else 100}\nphp_admin_value[max_execution_time]={900 if n=='intake' else 100}\nphp_admin_value[session.save_path]={d}/sessions\n''')
            p=start([a.fpm,'-F','-y',str(cfg)],n)
            for _ in range(100):
                if (d/(n+'.sock')).exists():break
                if p.poll() is not None:raise RuntimeError(n+' FPM failed')
                time.sleep(.1)
        cfg=d/'httpd.conf'; mods=['mpm_event','unixd','authz_core','log_config','proxy','proxy_fcgi','rewrite','dir','authz_host']
        conf=f'ServerRoot "{d}"\nListen 127.0.0.1:{port}\nServerName localhost\nPidFile "{d}/httpd.pid"\nErrorLog "{d}/httpd-error.log"\nMutex file:{d} default\n'
        for m in mods:conf+=f'LoadModule {m}_module /usr/libexec/apache2/mod_{m}.so\n'
        conf+=f'''Timeout {3 if a.scoped_smoke else 100}\n<Proxy "fcgi://cms-review-intake/">\nProxySet timeout=1800 connectiontimeout=5\n</Proxy>\nDocumentRoot "{site}/public"\n<Directory "/">\nAllowOverride None\nRequire all denied\n</Directory>\n<Directory "{site}/public">\nRequire all granted\nOptions -Indexes\nAllowOverride None\nRewriteEngine On\nRewriteCond %{{REQUEST_FILENAME}} !-f\nRewriteCond %{{REQUEST_FILENAME}} !-d\nRewriteRule ^ index.php [L]\n</Directory>\n<FilesMatch "\\.php$">\nSetHandler "proxy:unix:{d}/ordinary.sock|fcgi://localhost/"\n<If "%{{REQUEST_METHOD}} == 'POST' && %{{THE_REQUEST}} =~ m#^POST[ ]+/admin/market/developer-submit([? ]|$)#">\nSetHandler "proxy:unix:{d}/intake.sock|fcgi://cms-review-intake/"\n</If>\n</FilesMatch>\n'''
        cfg.write_text(conf); subprocess.run(['/usr/sbin/httpd','-t','-f',str(cfg)],check=True); hp=start(['/usr/sbin/httpd','-DFOREGROUND','-f',str(cfg)],'apache'); wait_ready(port,hp)
        jar=d/'cookies'; jar.touch();
        def req(path,fields=None,file=None,limit=None,anonymous=False,ctype=None,body=None,follow=False):
            args=['curl','-sS','--max-time','1800','-w','\n%{http_code}','-b',str(jar),'-c',str(jar)] if not anonymous else ['curl','-sS','--max-time','1800','-w','\n%{http_code}']
            if follow:args+=['-L']
            if limit:args+=['--limit-rate',limit]
            if file:
                for k,v in (fields or {}).items():args+=['-F',f'{k}={v}']
                args+=['-F',f'package=@{file};type=application/zip']
            elif fields:
                for k,v in fields.items():args+=['--data-urlencode',f'{k}={v}']
            if body is not None:args+=['-H','Content-Type: '+ctype,'--data-binary',body]
            raw=subprocess.check_output(args+[base+path]); data,status=raw.rsplit(b'\n',1);return int(status),data.decode(errors='replace')
        def token(x):return html.unescape(re.search(r'name="_csrf" value="([^"]+)"',x)[1])
        status,login=req('/admin/login'); check(status==200,'native login GET'); status,_=req('/admin/login',{'_csrf':token(login),'email':'fixture@example.invalid','password':'Isolated-ui-only!'},follow=True);check(status==200,'native login POST')
        status,form=req('/admin/market/developer-submit'); check(status==200 and 'name="package"' in form,'native developer form GET'); csrf=token(form)
        def makezip(size,ver):
            p=d/f'fixture-{ver}.zip'; pad=d/'padding';
            man=json.dumps({'product_id':'fixture.upload','package_type':'plugin','version':ver,'name':'Synthetic test'}).encode()
            def build(n):
                with pad.open('wb') as f:f.truncate(n)
                with zipfile.ZipFile(p,'w',compression=zipfile.ZIP_STORED) as z:z.writestr('manifest.json',man);z.write(pad,'payload.bin')
            build(0); overhead=p.stat().st_size;build(size-overhead);pad.unlink();assert p.stat().st_size==size;return p
        def receipts():
            p=d/'receipts.jsonl'; return [json.loads(x) for x in p.read_text().splitlines()] if p.exists() else []
        fields=lambda ver,t: {'_csrf':t,'package_type':'plugin','name':'Synthetic test','product_id':'fixture.upload','version':ver,'developer_name':'Fixture','developer_email':'fixture@example.invalid'}
        small=makezip(1024*1024,'0.0.1'); status,_=req('/admin/market/developer-submit',fields('0.0.1','invalid'),small);check(status==403 and not receipts(),'invalid CSRF rejects before receiver');status,_=req('/admin/market/developer-submit',fields('0.0.1',csrf),small,anonymous=True);check(status in (302,303,401,403) and not receipts(),'anonymous upload rejects before receiver')
        fixture_results=[]
        def submit(sz,ver,rate=None):
            f=makezip(sz,ver); expected=hashlib.file_digest(f.open('rb'),'sha256').hexdigest(); t=time.monotonic(); status,_=req('/admin/market/developer-submit',fields(ver,csrf),f,limit=rate); elapsed=time.monotonic()-t; r=receipts()[-1]; check(status in (302,303) and r['size']==sz and r['sha']==expected and r['version']==ver,'native submission exact bytes '+str(sz)); fixture_results.append({**r,'elapsed':elapsed,'status':status}); f.unlink()
        if a.slow:
            with concurrent.futures.ThreadPoolExecutor(max_workers=1) as ex:
                future=ex.submit(submit,119597914,'0.0.2','1M');time.sleep(5)
                t=time.monotonic(); s,_=req('/health',anonymous=True); health=time.monotonic()-t;check(s==200 and health<3,'ordinary GET while long upload stays responsive');future.result()
            check(fixture_results[-1]['elapsed']>100,'actual upload exceeded original 100 second deadline')
        elif a.scoped_smoke:
            submit(4194304,'0.0.2','512k'); check(fixture_results[-1]['elapsed']>3,'scoped backend completed beyond ordinary Apache deadline')
        else:submit(119597914,'0.0.2')
        if a.scoped_smoke: submit(2097152,'0.0.3')
        else:
            submit(500000000,'0.0.3')
            over=makezip(500000001,'0.0.4'); n=len(receipts());status,_=req('/admin/market/developer-submit',fields('0.0.4',csrf),over);check(status==422 and len(receipts())==n,'500000001-byte ZIP rejected by original application limit');over.unlink()
        status,b=req('/admin/market/submissions');check(status==200 and '0.0.2' in b and '0.0.3' in b,'native CMS submission receipt history persisted')
        for typ,body,expected in [('application/json','{"ok":true}',{'ok':True}),('application/x-www-form-urlencoded','a=1&b=two',{'a':'1','b':'two'}),('text/xml','<x/>',[]),('application/octet-stream','plain',[])]:
            s,b=req('/capture-fixture.php',ctype=typ,body=body);r=json.loads(b);check(s==200 and r['body']==expected and __import__('base64').b64decode(r['raw']).decode()==body,'ordinary raw body preserved '+typ)
        s,b=req('/capture-fixture.php',file=small,fields={'fixture':'yes'});r=json.loads(b);check(s==200 and r['body']=={'fixture':'yes'} and r['raw']=='' and r['file']=={'error':0,'size':1048576},'multipart fields and file survive and raw stream not read');small.unlink()
        ordinary=(d/'ordinary-access.log').read_text();intake=(d/'intake-access.log').read_text();check('GET /admin/market/developer-submit' in ordinary and 'POST /admin/market/developer-submit' not in ordinary and 'POST /admin/market/developer-submit' in intake and 'GET ' not in intake,'exact POST routed to separate bounded FPM; GET stays ordinary')
        check(all(not list((d/n).iterdir()) for n in ('ordinarytmp','intaketmp','receivertmp')),'temporary upload files cleaned')
        (out/'RESULT.json').write_text(json.dumps({'checks':checks,'submissions':fixture_results,'ordinary_access':ordinary,'intake_access':intake,'mock_only':True},indent=2)+'\n')
        print('PASS complete',len(checks),flush=True)
    finally:
        for p in reversed(children):
            if p.poll() is None:p.terminate()
        for p in reversed(children):
            try:p.wait(timeout=6)
            except subprocess.TimeoutExpired:p.kill();p.wait()
        for f in handles:f.close()
        for p in d.glob('*.log'):shutil.copyfile(p,out/p.name)
