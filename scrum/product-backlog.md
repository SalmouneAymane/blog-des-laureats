# Product Backlog — Graduates' Blog

This backlog supports the [Product Vision](../docs/produit/vision-produit.md).

## Epics

| Epic | Scope |
|---|---|
| **Lecture & Search** | Home page, article reading, categories, search, filters, and sharing. |
| **Authors & Profiles** | Graduate sign-in, profile management, CVs, and the graduate directory. |
| **Writing & Moderation** | Article drafting, editing, tagging, submission, review, publication, and archiving. |
| **Administration & API** | Roles and permissions, administrative controls, and secure JSON API access. |

## Prioritized User Stories

### Must Have — Essential for the first usable release

| ID | Epic | User story | Points |
|---|---|---|---:|
| **US-01** | Lecture & Search | As a reader, I want to read a complete published article so that I can learn from a graduate's experience and advice. | 2 |
| **US-02** | Lecture & Search | As a reader, I want to see the latest published articles on the home page so that I can discover new content. | 3 |
| **US-03** | Lecture & Search | As an administrator, I want to manage article categories so that readers can browse articles by topic. | 5 |
| **US-04** | Authors & Profiles | As a graduate, I want to sign in and manage my profile so that I can present my background to learners and recruiters. | 5 |
| **US-05** | Writing & Moderation | As a graduate author, I want to create and edit my articles and add tags so that I can share and organize my experience. | 5 |
| **US-06** | Writing & Moderation | As a graduate author, I want to save, submit, and archive my articles so that I can manage them through the editorial process. | 5 |
| **US-07** | Lecture & Search | As a reader, I want to search and filter articles without a full page reload so that I can find relevant content quickly. | 5 |
| **US-08** | Administration & API | As a teacher or administrator, I want to review pending articles and manage publishing permissions so that only authorized people publish appropriate content. | 8 |

### Should Have — Valuable improvements after the core release

| ID | Epic | User story | Points |
|---|---|---|---:|
| **US-09** | Authors & Profiles | As a recruiter, I want to browse the graduate directory so that I can discover candidates and view their profiles. | 3 |
| **US-11** | Administration & API | As an approved application integrator, I want to access blog data through a secure JSON API so that an authorized application can use the content. | 5 |

### Could Have — Useful enhancements when capacity allows

| ID | Epic | User story | Points |
|---|---|---|---:|
| **US-10** | Lecture & Search | As a reader, I want to see an estimated reading time on an article so that I can decide whether to read it now. | 1 |
| **US-12** | Lecture & Search | As a reader, I want to share an article link so that I can recommend useful advice to others. | 2 |

## Acceptance Criteria

### US-01 — Read a complete article

- A reader can open an article that has the **Published** status.
- The article page displays its title, author, publication date, category, tags, and complete content.
- Draft, pending, and archived articles are not available through the public article view.

### US-02 — See the latest articles on the home page

- The home page displays published articles, ordered from newest to oldest.
- Each article entry shows its title, author, publication date, and a link to the complete article.
- If no articles are published, the page displays a clear empty state.

### US-03 — Manage and browse categories

- An administrator can create, rename, and deactivate a category.
- A reader can view the available categories and open a category to see its published articles.
- Deactivated categories are not offered for new articles; existing published articles remain readable.

### US-04 — Sign in and manage a graduate profile

- A graduate can sign in with valid credentials and receives a clear error for invalid credentials.
- A signed-in graduate can view and update their own profile, including their biography, education, work experience, CV, and professional links.
- A graduate cannot edit another graduate's profile.
- A recruiter can view the profile's published information and the graduate's contact details provided for recruiter contact.

### US-05 — Write, edit, and tag articles

- A graduate author can create an article with a title and body.
- An author can edit their own article while it is in **Draft** or has been returned for changes.
- An author can add and remove tags from their article.
- An author cannot edit another author's article.

### US-06 — Manage article workflow states

- A new article starts in **Draft**.
- Its author can submit it for review, changing its status to **Pending**.
- Its author can archive their own article; archived articles are no longer shown in public article listings.
- Only a teacher or administrator can change a pending article to **Published**. The author cannot publish it directly.
- A published article can be archived by its author or an administrator.
- The current status is visible to the author and authorized reviewers.

### US-07 — Search and filter without a full page reload

- A reader can search published articles by title or content and filter them by category or tag.
- Results update without a full page reload.
- Search and filters can be cleared to show the full set of published articles.
- When there are no matches, the page displays a clear no-results message.

### US-08 — Review articles and manage publishing permissions

- A teacher or administrator can view the pending articles awaiting review.
- A teacher or administrator can publish a pending article or return it to its author with feedback.
- Only teachers and administrators can approve and publish articles.
- An administrator can assign and remove the teacher and administrator roles; users cannot grant roles to themselves.
- The system rejects attempts by unauthorized users to publish articles or change roles.

### US-09 — Browse the graduate directory

- A recruiter can view a directory of graduate profiles made available for recruitment.
- Selecting a graduate opens their profile and CV when provided.
- Contact details are available only when the graduate has chosen to provide them for recruiter contact.

### US-10 — Show estimated reading time

- A published article displays an estimated reading time in minutes.
- The estimate is calculated consistently from the article's word count.

### US-11 — Provide secure JSON API access

- The application provides versioned JSON endpoints for the blog data approved for API access.
- Protected endpoints require a valid Laravel Sanctum token.
- Requests without valid authorization receive an appropriate unauthorized response.
- Responses use JSON and do not expose draft, pending, or archived articles through public endpoints.

### US-12 — Share an article

- A reader can copy or share the link to a published article.
- The shared link opens the same published article for another reader.
- Sharing is not offered for draft, pending, or archived articles in the public interface.

