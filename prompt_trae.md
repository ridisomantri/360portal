Build a lightweight CMS using PHP Native and MySQL (no framework).

The CMS will power a hotel guest portal landing page that displays category cards.
Each card links to a CMS page created in the admin dashboard.

The system must include:

TECH STACK
PHP Native
MySQL
HTML
CSS
JavaScript

FEATURES

1. Landing Page

The landing page displays multiple cards.

Each card contains:
- title
- description
- background image
- button text
- button link

Cards must be configurable from the admin dashboard.

Cards should display in a responsive layout.

Each card links to a CMS page.

2. Card Management

Admin can:

- add card
- edit card
- delete card
- enable / disable card
- upload background image
- set card order
- set button text
- choose page link

Fields:

title
description
button_text
background_image
page_id
sort_order
status

3. Pages CMS

Admin can create pages with a rich text editor.

Page fields:

title
slug
content
featured_image
status
created_at

Pages are accessible via:

/page/{slug}

Example:
/page/restaurant

4. Blog / Posts

Admin can create blog posts.

Fields:

title
slug
excerpt
content
featured_image
status
created_at

Routes:

/blog
/blog/{slug}

5. Rich Text Editor

Use TinyMCE or another lightweight WYSIWYG editor.

6. Image Upload

Allow image upload for:

card background
page featured image
post featured image

Images should be stored in:

/uploads

7. Routing

Use .htaccess for clean URLs:

/page/{slug}
/blog/{slug}

8. Admin Dashboard

Admin features:

Dashboard
Card management
Pages management
Posts / blog
Media upload

9. Database

Tables required:

users
cards
pages
posts
media

10. Security

Use prepared statements (PDO).
Basic admin authentication using sessions.