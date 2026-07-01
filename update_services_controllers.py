import os, re

services_dir = os.path.join("app", "Services")
controllers_dir = os.path.join("app", "Http", "Controllers", "API", "Admin")

# Update Services
for root, dirs, files in os.walk(services_dir):
    for file in files:
        if file.endswith("Service.php") and "LandingPageFacadeService" not in file and "ThemeService" not in file:
            path = os.path.join(root, file)
            with open(path, "r", encoding="utf-8") as f: content = f.read()
            
            # public function getAll($perPage = 10) {
            #    return $this->repository->getAllPaginated($perPage);
            # }
            content = re.sub(
                r"public function getAll\(\$perPage = 10\)\s*\{\s*return \$this->repository->getAllPaginated\(\$perPage\);\s*\}",
                r"public function getAll($perPage = 10, ?string $theme = null) {\n        return $this->repository->getAllPaginated($perPage, false, $theme);\n    }",
                content
            )
            # Some services might just have `getAllPaginated($perPage)` without the second parameter `onlyActive`, so if it errors, we'll fix it.
            # Actually, the repo interface is `getAllPaginated(int $perPage = 10, bool $onlyActive = false, ?string $theme = null)`
            
            # Let's use a safer regex for Services
            content = re.sub(
                r"public function getAll\(\$perPage = (\d+)\)\s*\{",
                r"public function getAll($perPage = \1, ?string $theme = null) {",
                content
            )
            content = re.sub(
                r"getAllPaginated\(\$perPage\)",
                r"getAllPaginated($perPage, false, $theme)",
                content
            )
            
            # Also for AboutSectionService which doesn't have paginated
            if "AboutSectionService.php" in file:
                content = re.sub(
                    r"public function getAbout\(\)\s*\{",
                    r"public function getAbout(?string $theme = null) {",
                    content
                )
                content = re.sub(
                    r"getAbout\(\)",
                    r"getAbout($theme)",
                    content
                )
            
            with open(path, "w", encoding="utf-8") as f: f.write(content)

# Update Controllers
for root, dirs, files in os.walk(controllers_dir):
    for file in files:
        if file.endswith("Controller.php"):
            path = os.path.join(root, file)
            with open(path, "r", encoding="utf-8") as f: content = f.read()
            
            # $this->service->getAll($perPage) -> $this->service->getAll($perPage, $request->query('theme'))
            content = re.sub(
                r"->getAll\(\$perPage\)",
                r"->getAll($perPage, $request->query('theme'))",
                content
            )
            
            # AboutSectionController
            content = re.sub(
                r"->getAbout\(\)",
                r"->getAbout($request->query('theme'))",
                content
            )
            
            with open(path, "w", encoding="utf-8") as f: f.write(content)

print("Updated Services and Controllers")
