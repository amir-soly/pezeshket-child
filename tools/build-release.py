"""Build an installable theme ZIP, including the locally supplied font files.

Usage: python tools/build-release.py /path/to/pezeshket-child-0.2.19.zip
The licensed fonts stay outside the public Git repository.
"""

from pathlib import Path
import datetime
import hashlib
import re
import subprocess
import sys
import zipfile


ROOT = Path(__file__).resolve().parents[1]
FONT_NAMES = (
    'IRANSansWeb.woff2',
    'IRANSansWeb_UltraLight.woff2',
    'IRANSansWeb_Light.woff2',
    'IRANSansWeb_Medium.woff2',
    'IRANSansWeb_Bold.woff2',
    'IRANSansWeb_Black.woff2',
    'IRANSansX-Regular.woff2',
    'IRANSansX-Medium-1.woff2',
    'IRANSansX-Bold.woff2',
)


def build(output: Path) -> None:
    version = re.search(r'^Version:\s*(\S+)', (ROOT / 'style.css').read_text(), re.M)
    if not version or output.name != f'pezeshket-child-{version.group(1)}.zip':
        raise SystemExit('Output filename must match the theme version in style.css')

    files = set(subprocess.check_output(['git', 'ls-files', '-z'], cwd=ROOT).decode().split('\0')) - {''}
    files = {name for name in files if name != '.gitignore' and not name.startswith(('docs/', 'companion/'))}
    for name in FONT_NAMES:
        path = ROOT / 'assets' / 'fonts' / name
        if not path.is_file() or not path.read_bytes().startswith(b'wOF2'):
            raise SystemExit(f'Missing or invalid bundled font: {path}')
        files.add(f'assets/fonts/{name}')

    output.parent.mkdir(parents=True, exist_ok=True)
    stamp = int(subprocess.check_output(['git', 'show', '-s', '--format=%ct', 'HEAD'], cwd=ROOT).strip())
    date = datetime.datetime.fromtimestamp(stamp, datetime.timezone.utc).timetuple()[:6]
    with zipfile.ZipFile(output, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for name in sorted(files):
            info = zipfile.ZipInfo('pezeshket-child/' + name, date_time=date)
            info.external_attr = 0o100644 << 16
            info.compress_type = zipfile.ZIP_DEFLATED
            archive.writestr(info, (ROOT / name).read_bytes(), compress_type=zipfile.ZIP_DEFLATED, compresslevel=9)

    with zipfile.ZipFile(output) as archive:
        if archive.testzip() is not None:
            raise SystemExit('ZIP integrity check failed')
        for name in FONT_NAMES:
            if archive.read('pezeshket-child/assets/fonts/' + name) != (ROOT / 'assets' / 'fonts' / name).read_bytes():
                raise SystemExit(f'Font differs in archive: {name}')
    print(f'{output} | files={len(files)} | fonts={len(FONT_NAMES)} | sha256={hashlib.sha256(output.read_bytes()).hexdigest()}')


if __name__ == '__main__':
    if len(sys.argv) != 2:
        raise SystemExit('Usage: python tools/build-release.py /path/to/pezeshket-child-VERSION.zip')
    build(Path(sys.argv[1]).resolve())
