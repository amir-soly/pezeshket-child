"""Build the companion push plugin ZIP with its locked Composer dependencies."""

from pathlib import Path
import hashlib
import re
import sys
import zipfile


ROOT = Path(__file__).resolve().parents[1] / 'companion' / 'pezeshket-push'


def build(output: Path) -> None:
    header = (ROOT / 'pezeshket-push.php').read_text()
    version = re.search(r'^ \* Version:\s*(\S+)', header, re.M)
    if not version or output.name != f'pezeshket-push-{version.group(1)}.zip':
        raise SystemExit('Output filename must match the plugin version')
    required = ('pezeshket-push.php', 'composer.lock', 'vendor/autoload.php',
                'vendor/minishlink/web-push/src/WebPush.php', 'assets/push.js', 'assets/push.css')
    for name in required:
        if not (ROOT / name).is_file():
            raise SystemExit(f'Missing plugin dependency: {name}')
    files = sorted(path for path in ROOT.rglob('*') if path.is_file() and '.git' not in path.parts)
    output.parent.mkdir(parents=True, exist_ok=True)
    with zipfile.ZipFile(output, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for path in files:
            archive.write(path, 'pezeshket-push/' + str(path.relative_to(ROOT)))
    with zipfile.ZipFile(output) as archive:
        if archive.testzip() is not None:
            raise SystemExit('Plugin ZIP integrity check failed')
        for name in required:
            if archive.read('pezeshket-push/' + name) != (ROOT / name).read_bytes():
                raise SystemExit(f'Plugin file differs in ZIP: {name}')
    print(f'{output} | files={len(files)} | sha256={hashlib.sha256(output.read_bytes()).hexdigest()}')


if __name__ == '__main__':
    if len(sys.argv) != 2:
        raise SystemExit('Usage: python tools/build-push.py /path/to/pezeshket-push-VERSION.zip')
    build(Path(sys.argv[1]).resolve())
