#!/usr/bin/env python3
"""Build installable WordPress theme and plugin archives without site secrets."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
import hashlib

root = Path(__file__).resolve().parent.parent
dist = root / 'dist'
dist.mkdir(exist_ok=True)
packages = {
    'lebaschi': root / 'wordpress/wp-content/themes/lebaschi',
    'lebaschi-store': root / 'wordpress/wp-content/plugins/lebaschi-store',
}
for name, source in packages.items():
    destination = dist / (name + '.zip')
    with ZipFile(destination, 'w', ZIP_DEFLATED, compresslevel=9) as archive:
        for path in sorted(source.rglob('*')):
            if path.is_file() and not path.is_symlink():
                archive.write(path, Path(name) / path.relative_to(source))
    with ZipFile(destination) as archive:
        assert archive.testzip() is None, 'Corrupt zip'
        files = archive.namelist()
        assert all(f.startswith(name + '/') and '..' not in f.split('/') for f in files)
        assert name + '/LICENSE.txt' in files, 'License missing'
        assert not any(f.endswith(('.env', '.sql', '.sql.gz', 'admin.txt', 'wp-config.php')) for f in files), 'Secret data in archive'
        assert all('/.local/' not in f and '/node_modules/' not in f for f in files)
    print(name + '.zip', len(files), 'files', destination.stat().st_size, 'bytes')
    digest = hashlib.sha256(destination.read_bytes()).hexdigest()
    (dist / (name + '.zip.sha256')).write_text(digest + '  ' + destination.name + '\n')
