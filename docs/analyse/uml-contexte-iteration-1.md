# Context Diagram — Iteration 1

**Phase:** Analysis  
**Iteration:** 1

## Purpose

The context diagram represents the Laureates’ Blog as a **black box** and identifies the external actors that interact with it. It does not show internal code or implementation details.

## Diagram

```mermaid
flowchart LR
    Israa["Learner / Visitor (Israa)"]
    Amine["Laureate Author (Amine)"]
    Khawla["Moderator / Administrator (Khawla)"]
    Blog["Laureates Blog"]

    Israa -->|"Browse and read published articles"| Blog
    Amine -->|"Write and follow articles"| Blog
    Khawla -->|"Moderate articles and categories"| Blog
```

## Actors

- **Israa — Learner / Visitor:** Reads published articles and searches for practical graduate experience.
- **Amine — Laureate Author:** Writes and manages articles for the Laureates’ Blog.
- **Khawla — Moderator / Administrator:** Reviews articles and manages publication and category-related moderation.
