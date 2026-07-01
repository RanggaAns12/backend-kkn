import os, re

models = ['HeroSection.php', 'AboutSection.php', 'Service.php', 'Project.php', 'WhyChooseUs.php', 'CompanyStatistic.php', 'Process.php', 'Client.php', 'Testimonial.php', 'Timeline.php', 'Faq.php', 'CompanyStory.php', 'Vision.php', 'Mission.php', 'CoreValue.php', 'CompanyGallery.php', 'FeatureList.php', 'Article.php']

for model in models:
    path = os.path.join('app', 'Models', model)
    if os.path.exists(path):
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
            
        if 'use App\\Traits\\HasTheme;' not in content:
            content = re.sub(r'(class\s+[A-Za-z0-9_]+\s+extends\s+[A-Za-z0-9_]+)', r'use App\\Traits\\HasTheme;\n\n\1', content)
            
        if 'use HasTheme;' not in content:
            content = re.sub(r'(class\s+[A-Za-z0-9_]+\s+extends\s+[A-Za-z0-9_]+[^{]*\{)', r'\1\n    use HasTheme;', content)

        with open(path, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f'Updated {model}')
