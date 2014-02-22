Axioma Feedback Bundle
======================

Installation
-------------
    1. Download FeedbackBundle using composer
    2. Enable the Bundle
    3. Install assets
    4. Update database schema
    5. (Optionally) Change group and label for sonata dashboard

    - Add line to the block "require":
        "axioma/feedback-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":[
                { "type":"vcs", "url":"git@lab.axioma.lv:symfony2/feedbackbundle.git" }
        ],

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\FeedbackBundle\FeedbackBundle(),"

    - Install new assets:
        php app/console assets:install web --symlink

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Add 2 parameters to your services.yml:
        axioma.feedback.admin.group: 'Content'
        axioma.feedback.admin.label: 'Feedback'