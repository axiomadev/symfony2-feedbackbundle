Axioma Feedback Bundle
======================

Add feedback system for your project

Features
-------------

- Adds fully functional section to the SonataAdmin

Preview
-------------
![Page Bundle](http://i.imgur.com/FL3psqB.png)

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download FeedbackBundle via composer
4. Enable the Bundle
5. Install assets
6. Update your database schema
7. (Optionally) Change group for sonata dashboard
8. (Optionally) Change label for sonata dashboard

***

#### 1. Add line to the block "require":

```yaml
"axioma/feedback-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/feedback-bundle
```

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\FeedbackBundle\FeedbackBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 6.Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. (Optionally) Add parameter to your services.yml

```yaml
axioma.feedback.admin.group: 'Services'
```

#### 8. (Optionally) Add parameter to your services.yml

```yaml
axioma.feedback.admin.label: 'Feedback'
```