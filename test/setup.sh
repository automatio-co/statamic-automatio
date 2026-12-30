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
# Statamic hashes the password of such a file when it reads it.
printf 'name: Boss\nsuper: true\npassword: Test-password-1\n' > users/boss@example.com.yaml
printf 'name: Reader\npassword: Test-password-1\nroles:\n  - reader\n' > users/reader@example.com.yaml
php please stache:clear
