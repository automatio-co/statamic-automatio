#!/bin/sh
# A collection with a Bard field, two users and one role without the permission: test/setup.sh, in the folder of the site
set -e
mkdir -p content/collections/articles resources/blueprints/collections/articles resources/users users
printf 'title: Articles\n' > content/collections/articles.yaml
cat > resources/blueprints/collections/articles/article.yaml <<'Y'
title: Article
tabs:
  main:
    display: Main
    sections:
      -
        fields:
          -
            handle: title
            field: { type: text, required: true }
          -
            handle: content
            field: { type: bard, display: Content, buttons: [h2, h3, bold, italic, unorderedlist, orderedlist, anchor] }
Y
cat > resources/users/roles.yaml <<'Y'
reader:
  title: Reader
  permissions:
    - 'access cp'
    - 'view articles entries'
Y
printf 'AUTOMATIO_API_KEY=test-key\nAUTOMATIO_COLLECTION=articles\n' >> .env
sed -i 's/^STATAMIC_PRO_ENABLED=.*/STATAMIC_PRO_ENABLED=true/' .env
php please make:user boss@example.com --super --password=Test-password-1 --name=Boss --no-interaction
php please make:user reader@example.com --password=Test-password-1 --name=Reader --no-interaction
printf 'roles:\n  - reader\n' >> users/reader@example.com.yaml
php please stache:clear
