# Homepage User Flow — Blog des Lauréats

## 1. Actors and Journey Objectives

- **Youssef (Learner / Reader):** Wants to find concrete experience reports, interview advice, career guidance, and technical tutorials relevant to his studies and job search.
- **Sara (Graduate / Author):** Wants to access her laureate area quickly to write a new article or review the articles she has published.
- **Visitor (External Visitor / Recruiter):** Wants to discover the training ecosystem and assess the graduates' experience and technical activity.

The main homepage objectives are to:

1. Present the blog's purpose immediately in the hero section.
2. Help users filter articles by category or find an article by search.
3. Browse article cards and open a quick-read modal for a fast overview.
4. Navigate to a graduate/alumni profile to learn more about the author.
5. Provide graduates and moderators with access to `/login` through the **Espace Lauréat** entry point.

## 2. Mermaid User Flow Diagram (`flowchart TD`)

```mermaid
flowchart TD
    A["Arrival on the homepage (/)"] --> B["Read the Hero Section"]
    B --> C{"Choose an action"}

    C -->|"Select category"| D["Filter articles by category"]
    C -->|"Enter search text"| E["Search articles"]
    C -->|"Open Espace Lauréat"| F["Navigate to /login"]

    D --> G{"Any matching articles?"}
    E --> G

    G -->|"Yes"| H["View article cards"]
    G -->|"No"| I["Display Empty State"]
    I --> J{"Choose recovery action"}
    J -->|"Reset filters"| C
    J -->|"Edit search"| E

    H --> K{"Choose article action"}
    K -->|"Open quick-read modal"| L["Read article preview"]
    K -->|"Open graduate/alumni profile"| M["Open fiche lauréat"]
    K -->|"Continue browsing"| N["Change page or refine filters"]

    N --> C
    L --> O{"Continue?"}
    M --> O
    O -->|"Yes"| H
    O -->|"No"| P(["Leave the homepage"])

    F --> Q["Login page"]
```

## 3. Step-by-Step Breakdown & Edge Cases

### Navbar

- The entry point is the root URL `/`.
- The navbar shows the Blog des Lauréats logo, navigation links, global search access, and the **Espace Lauréat** button.
- The **Espace Lauréat** action navigates to `/login`.
- On mobile, navigation links are placed in a collapsible hamburger menu.

### Hero Section

- The hero communicates the blog's purpose: discovering the experience and practical knowledge of Solicode graduates.
- It presents a short value proposition and key indicators such as graduate, article, and real-experience counts.
- The primary **Explore the articles** call-to-action scrolls users to the article grid.

### Filters & Search

- Category badges allow users to switch quickly between **All**, **Career Advice**, **Laravel Tutorials**, **Professional Integration**, and **Architecture & Best Practices**.
- Selecting a category updates the article grid without a full page reload.
- Entering text in search filters the articles by the matching keyword.
- If category and search criteria produce no matches, the system displays the empty state and recovery options.

### Article Cards

- Each card shows a category badge, title, short introduction, author avatar and name, publication date, and estimated reading time.
- Clicking an article card or title opens a quick-read modal with a summary or preview.
- Clicking the author's name or profile area opens the **fiche lauréat** with the graduate's professional information and social links.

### Pagination

- Pagination appears below the article grid when the number of articles exceeds the page size.
- Users can change pages to browse additional articles while preserving the current search or category criteria when possible.

### Edge Cases

- **Empty state:** If no article matches the search or filter criteria, show a clear illustration or message stating that no articles were found. Display a **Reset filters** action and allow the user to edit the search.
- **Mobile view:** Display one article card per row, keep category filters horizontally scrollable, and move navbar links into a collapsible mobile menu.
- **Error state:** If articles or resources fail to load, show a concise error message and a clear action to retry or return to the homepage.
