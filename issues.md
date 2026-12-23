# Sprint 1 Issues - US-01

Each block below can be used as the title and description of a GitHub issue. Replace `#X` with the actual issue number in the commit message.

## Issue 1 - US-01 Design: UML and ADR-01

**US-01** - Read a complete published article

### Expected work

- Add the sequence or use-case diagram for public article reading.
- Write `ADR-01` to explain the choice of server-side loading through Laravel/Eloquent.

### Acceptance criteria

- The reader journey to the article page is represented clearly.
- The Article, Author, Category, and Tag relationships are identified.
- `ADR-01` justifies the selected solution.

**Commit:** `docs: document US-01 design (Closes #X)`

## Issue 2 - US-01: Prepare Article Data

**US-01** - Read a complete published article

### Expected work

- Verify or create the required Article, Author, Category, and Tag tables or fields.
- Prepare test data with at least one `Published` article and articles in non-public states.

### Acceptance criteria

- Displayed data comes from the database.
- The required relationships exist.
- Required migrations and seeders are reproducible.

**Commit:** `feat: prepare published article data (Closes #X)`

## Issue 3 - US-01: Display a Published Article

**US-01** - Read a complete published article

### Expected work

- Add the public article-reading route.
- Load only an article whose status is `Published`.
- Return a 404 response for a missing or non-published article.

### Acceptance criteria

- The Article, Author, Category, and Tag fields are available to the view.
- `Draft`, `Pending`, and `Archived` articles are rejected.

**Commit:** `feat: implement public article reading (Closes #X)`

## Issue 4 - US-01: Create the Complete Reading Page

**US-01** - Read a complete published article

### Expected work

- Create the responsive article-reading page.
- Display the title, author, publication date, category, tags, and complete content.
- Handle the 404 state with a clear presentation.

### Acceptance criteria

- All required fields are visible.
- The layout is usable on mobile and desktop.
- Styles follow the existing UI Kit.

**Commit:** `feat: create article reading page (Closes #X)`

## Issue 5 - US-01: Test Article Reading Rules

**US-01** - Read a complete published article

### Expected work

- Test access to a `Published` article.
- Test rejection of `Draft`, `Pending`, and `Archived` articles.
- Verify that the expected article information is displayed.

### Acceptance criteria

- At least one positive test covers complete article reading.
- The three non-public states are rejected.
- An unknown URL returns 404.
- All targeted tests pass.

**Commit:** `test: cover public article reading (Closes #X)`

## Issue 6 - US-01: Close the Sprint Review and Retrospective

**US-01** - Read a complete published article

### Expected work

- Present the feature to the Product Owner.
- Record acceptance or remaining actions.
- Document improvements decided during the Retrospective.

### Acceptance criteria

- The Review records the observed results.
- Product Owner feedback is recorded.
- The Retrospective lists concrete actions for the following Sprint.

**Commit:** `docs: close US-01 sprint review (Closes #X)`
