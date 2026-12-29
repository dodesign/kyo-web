"""Upload only static viewer and encrypted files to the isolated review directory."""
from ftplib import FTP_TLS,error_perm
import ssl,os,re,pathlib
from contextlib import suppress
base=pathlib.Path('public')
patterns=r'(?:index\.html|viewer\.js|viewer\.css|health\.txt|[0-9a-f]{24}/(?:catalog|[0-9a-f]{16})\.bin)'
items=[p for p in base.rglob('*') if p.is_file()]
assert all(not p.is_symlink() and re.fullmatch(patterns,p.relative_to(base).as_posix()) for p in items)
def cdnew(ftp,name):
 try:ftp.cwd(name)
 except error_perm:
  ftp.mkd(name)
  ftp.cwd(name)
def put(ftp,p):
 with p.open('rb') as f:ftp.storbinary('STOR '+p.name,f,blocksize=65536)
 assert ftp.size(p.name)==p.stat().st_size
with FTP_TLS(context=ssl.create_default_context(),timeout=45) as ftp:
 ftp.connect('ftp.lolipop.jp',21)
 ftp.login(os.environ['USERNAME'],os.environ['PASSWORD'])
 ftp.prot_p()
 ftp.cwd('/moin-moin')
 cdnew(ftp,'image-review')
 ftp.voidcmd('TYPE I')
 for p in sorted(base.glob('*'), key=lambda p:p.name=='index.html'):
  if p.is_file():put(ftp,p)
 for folder in sorted(p for p in base.iterdir() if p.is_dir()):
  files=list(folder.glob('*.bin'))
  if not files:continue
  assert re.fullmatch('[0-9a-f]{24}',folder.name)
  cdnew(ftp,folder.name)
  try: present=ftp.size('catalog.bin')
  except error_perm:present=None
  if present!=(folder/'catalog.bin').stat().st_size:
   for p in sorted(files,key=lambda x:x.name=='catalog.bin'):put(ftp,p)
   print('Preview ready:',len(files))
  ftp.cwd('..')

