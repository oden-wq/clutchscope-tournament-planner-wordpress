from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED, ZipInfo
root = Path(__file__).resolve().parents[1]
out = root / 'dist/clutchscope-tournament-planner-1.0.1.zip'
out.parent.mkdir(exist_ok=True)
files = ['clutchscope-tournament-planner.php', 'uninstall.php', 'readme.txt', 'LICENSE', 'assets/widget.js', 'assets/widget.css']
with ZipFile(out, 'w', ZIP_DEFLATED) as archive:
    for name in files:
        info = ZipInfo('clutchscope-tournament-planner/' + name)
        info.external_attr = 0o100644 << 16
        info.compress_type = ZIP_DEFLATED
        archive.writestr(info, (root / name).read_bytes())
print(out)
