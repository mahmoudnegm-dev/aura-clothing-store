import pathlib

p = pathlib.Path('public/deploy.php')
s = p.read_text(encoding='utf-8')
if "display_errors" not in s:
    s = s.replace("header('Content-Type: text/plain; charset=utf-8');",
                  "header('Content-Type: text/plain; charset=utf-8');\nini_set('display_errors', '1');\nerror_reporting(E_ALL);")
    s = s.replace("require $root.'/vendor/autoload.php';",
                  "if (! is_file($root.'/vendor/autoload.php')) { exit('vendor missing at '.$root); }\nrequire $root.'/vendor/autoload.php';")
p.write_text(s, encoding='utf-8')
print(s[:600])
