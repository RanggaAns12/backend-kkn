import os, glob, re

models = ['HeroSection.php', 'AboutSection.php', 'Service.php', 'Project.php', 'WhyChooseUs.php', 'CompanyStatistic.php', 'Process.php', 'Client.php', 'Testimonial.php', 'Timeline.php', 'Faq.php', 'CompanyStory.php', 'Vision.php', 'Mission.php', 'CoreValue.php', 'CompanyGallery.php', 'FeatureList.php', 'Article.php']

for model in models:
    path = os.path.join('app', 'Models', model)
    if os.path.exists(path):
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
        
        # Look for #[Fillable(['...'])] spanning multiple lines
        def repl(match):
            arr = match.group(1)
            if "'theme'" not in arr and '"theme"' not in arr:
                return f"#[Fillable(['theme', {arr}])]"
            return match.group(0)
            
        new_content = re.sub(r"#\[Fillable\(\[(.*?)\]\)\]", repl, content, flags=re.DOTALL)
        if new_content != content:
            with open(path, 'w', encoding='utf-8') as f:
                f.write(new_content)
            print(f'Updated {model}')
