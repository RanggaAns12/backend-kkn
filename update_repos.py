import os, re

contracts_dir = os.path.join("app", "Repositories", "Contracts")
eloquent_dir = os.path.join("app", "Repositories", "Eloquent")

def update_files(directory):
    for root, dirs, files in os.walk(directory):
        for file in files:
            if file.endswith(".php") and file not in ["SettingRepositoryInterface.php", "ContactRepositoryInterface.php", "SettingRepository.php", "ContactRepository.php"]:
                path = os.path.join(root, file)
                with open(path, "r", encoding="utf-8") as f:
                    content = f.read()
                
                # Add ?string $theme = null to interface getAllPaginated
                content = re.sub(
                    r"public function getAllPaginated\((.*?)\)\s*:\s*LengthAwarePaginator;",
                    lambda m: "public function getAllPaginated(" + (m.group(1) + ", ?string $theme = null" if m.group(1) else "?string $theme = null") + "): LengthAwarePaginator;",
                    content
                )
                
                # Add ?string $theme = null to repository definition getAllPaginated
                content = re.sub(
                    r"public function getAllPaginated\((.*?)\)\s*:\s*LengthAwarePaginator\s*\{",
                    lambda m: "public function getAllPaginated(" + (m.group(1) + ", ?string $theme = null" if m.group(1) else "?string $theme = null") + "): LengthAwarePaginator\n    {",
                    content
                )

                # Inject $query->ofTheme($theme); in the repository
                content = re.sub(
                    r"(\$query\s*=\s*[A-Za-z0-9_]+::query\(\);)",
                    r"\1\n\n        if (isset($theme)) {\n            $query->ofTheme($theme);\n        }",
                    content
                )
                
                # Add ?string $theme = null to interface getAll
                content = re.sub(
                    r"public function getAll\((.*?)\)\s*:\s*Collection;",
                    lambda m: "public function getAll(" + (m.group(1) + ", ?string $theme = null" if m.group(1) else "?string $theme = null") + "): Collection;",
                    content
                )
                
                # Add ?string $theme = null to repository definition getAll
                content = re.sub(
                    r"public function getAll\((.*?)\)\s*:\s*Collection\s*\{",
                    lambda m: "public function getAll(" + (m.group(1) + ", ?string $theme = null" if m.group(1) else "?string $theme = null") + "): Collection\n    {",
                    content
                )

                # Inject $query->ofTheme($theme); in the repository getAll if it uses query
                # For HeroSectionRepository it uses Cache::rememberForever and directly calls HeroSection::where...
                # We need to manually fix HeroSectionRepository
                
                with open(path, "w", encoding="utf-8") as f:
                    f.write(content)

update_files(contracts_dir)
update_files(eloquent_dir)
print("Updated interfaces and repositories for paginated queries.")
