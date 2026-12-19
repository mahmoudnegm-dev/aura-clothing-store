import pathlib

p = pathlib.Path('public/deploy.php')
s = p.read_text(encoding='utf-8')
s = s.replace("require __DIR__.'/vendor/autoload.php';",
              "$root = dirname(__DIR__);\nrequire $root.'/vendor/autoload.php';")
s = s.replace("$app = require_once __DIR__.'/bootstrap/app.php';",
              "$app = require_once $root.'/bootstrap/app.php';")
p.write_text(s, encoding='utf-8')
print('fixed deploy.php')
