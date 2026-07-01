import os, re

requests_dir = os.path.join("app", "Http", "Requests")
skip_requests = ["StoreSettingRequest.php", "UpdateSettingRequest.php", "StoreContactRequest.php", "UpdateContactRequest.php"]

for root, dirs, files in os.walk(requests_dir):
    for file in files:
        if file.endswith("Request.php") and file not in skip_requests:
            path = os.path.join(root, file)
            with open(path, "r", encoding="utf-8") as f:
                content = f.read()
                
            if "'theme' =>" not in content and '"theme" =>' not in content:
                content = re.sub(
                    r"(public function rules\(\)\s*:\s*array\s*\{\s*return\s*\[)",
                    r"\1\n            'theme' => 'required|string|in:fabrikasi,renovasi',",
                    content
                )
                with open(path, "w", encoding="utf-8") as f:
                    f.write(content)

print("Updated Form Requests")
