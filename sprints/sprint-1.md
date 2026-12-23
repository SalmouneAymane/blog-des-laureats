# Sprint 1 - US-01 Read an Article

## 1. Learning Level

- Level: **Discover (Imitate)**
- User Story: **US-01** - Read a complete published article
- Epic: **Reading & Search**
- Estimate: **2 points**

## 2. Sprint Goal

Enable a reader to open a published article and display its complete content and essential information while enforcing public access rules.

## 3. Acceptance Criteria

- The reader can open only an article with the **Published** status.
- The page displays the title, author, publication date, category, tags, and complete content.
- **Draft**, **Pending**, and **Archived** articles are not accessible through the public view.
- A missing or non-published article URL displays a 404 error.

## 4. Sprint Tasks

GitHub issue numbers will be added after the issues are created. No numbers are invented here.

| Issue | Area | Associated commit |
|---|---|---|
| US-01 Design: UML and ADR-01 | Design | `docs: document US-01 design (Closes #X)` |
| US-01: Prepare Article Data | Database | `feat: prepare published article data (Closes #X)` |
| US-01: Display a Published Article | Back-end | `feat: implement public article reading (Closes #X)` |
| US-01: Create the Complete Reading Page | Front-end | `feat: create article reading page (Closes #X)` |
| US-01: Test Article Reading Rules | Tests | `test: cover public article reading (Closes #X)` |
| US-01: Close the Sprint Review and Retrospective | Closure | `docs: close US-01 sprint review (Closes #X)` |

Detailed, publication-ready templates are available in [issues.md](../issues.md).

## 5. Definition of Done

- [ ] The six technical tasks are published as GitHub issues and linked to **US-01**.
- [ ] The UML design and ADR-01 are documented.
- [ ] The model and required data support reading a published article.
- [ ] The public route applies the `Published` state and returns 404 for other states.
- [ ] The page displays all required fields and remains usable on mobile.
- [ ] Tests cover authorized and denied access.
- [ ] All scoped tests pass.
- [ ] Each commit closes its issue with `Closes #<issue-number>`.
- [ ] The Review is conducted with the Product Owner.
- [ ] The Retrospective records improvements for the following Sprint.
