import os, glob, re

models_dir = "app/Models"
for path in glob.glob(os.path.join(models_dir, "*.php")):
    with open(path, "r", encoding="utf-8") as f:
        content = f.read()

    if "use App\\Traits\\HasTheme;" in content:
        # First, remove it from wherever it is, ignoring `    use HasTheme;` inside the class
        # Be careful not to remove the trait use inside the class
        content = re.sub(r"^use App\\Traits\\HasTheme;\s*\n", "", content, flags=re.MULTILINE)
        
        # Put it at the top, just after namespace
        if "use App\\Traits\\HasTheme;" not in content:
            content = re.sub(r"(namespace App\\Models;\s*\n)", r"\1\nuse App\\Traits\\HasTheme;\n", content)

        with open(path, "w", encoding="utf-8") as f:
            f.write(content)

print("Fixed models")
