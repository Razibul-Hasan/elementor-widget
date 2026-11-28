# Writes languages/elementor-widget.pot from the PHP files (use when wp-cli is not available).
# Usage, from the plugin folder: python tools/make-pot.py
import os
import re

root = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')
call = re.compile(r"\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'elementor-widget'\s*\)")
strings = {}

for folder, dirs, files in os.walk(root):
    dirs[:] = [d for d in dirs if d not in ('node_modules', 'vendor', 'build', 'languages', 'tools', 'tests')]
    for name in sorted(files):
        if not name.endswith('.php'):
            continue
        path = os.path.join(folder, name)
        text = open(path, encoding='utf-8').read()
        for match in call.finditer(text):
            value = match.group(1).replace("\\'", "'").replace('\\\\', '\\')
            where = '%s:%d' % (os.path.relpath(path, root).replace(os.sep, '/'), text.count('\n', 0, match.start()) + 1)
            strings.setdefault(value, []).append(where)


def quote(value):
    return '"%s"' % value.replace('\\', '\\\\').replace('"', '\\"').replace('\n', '\\n')


out = ['msgid ""', 'msgstr ""', '"Project-Id-Version: BWE Elementor Widgets\\n"', '"Content-Type: text/plain; charset=UTF-8\\n"', '"X-Domain: elementor-widget\\n"', '']
for value, places in sorted(strings.items(), key=lambda item: item[1][0]):
    out += ['#: ' + ' '.join(places[:3]), 'msgid ' + quote(value), 'msgstr ""', '']

os.makedirs(os.path.join(root, 'languages'), exist_ok=True)
open(os.path.join(root, 'languages', 'elementor-widget.pot'), 'w', encoding='utf-8', newline='\n').write('\n'.join(out))
print(len(strings), 'strings')
