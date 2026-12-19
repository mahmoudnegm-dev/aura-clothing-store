"""Upload files over one FTP session and verify each with SIZE."""
import ftplib, os, sys, time

HOST, USER = 'ftpupload.net', 'if0_43733480'
PASS = open('/tmp/a.pass').read().strip()

pairs = []
args = sys.argv[1:]
for i in range(0, len(args), 2):
    pairs.append((args[i], args[i + 1]))

ftp = ftplib.FTP(HOST, timeout=60)
ftp.login(USER, PASS)
ftp.set_pasv(True)
ftp.voidcmd('TYPE I')
fail = 0
for local, remote in pairs:
    want = os.path.getsize(local)
    got = -1
    for attempt in range(3):
        try:
            ftp.delete(remote)
        except Exception:
            pass
        with open(local, 'rb') as fh:
            try:
                ftp.storbinary('STOR ' + remote, fh, blocksize=65536)
            except Exception as exc:
                print('error', remote, exc)
                try:
                    ftp = ftplib.FTP(HOST, timeout=60); ftp.login(USER, PASS); ftp.set_pasv(True)
                except Exception:
                    pass
                continue
        try:
            ftp.voidcmd('TYPE I')
            got = ftp.size(remote)
        except Exception as exc:
            print('size error', remote, exc)
            got = -1
        if got == want:
            print('ok  ', remote, got)
            break
        print('retry', remote, 'want', want, 'got', got)
    if got != want:
        print('FAIL', remote, 'want', want, 'got', got)
        fail += 1
ftp.quit()
sys.exit(1 if fail else 0)
