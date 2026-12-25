# Iterative UML Modeling — Sprint 1

## Purpose

This document explains how to distinguish **Analysis** from **Design** and how to manage UML diagram versions during the Laureates’ Blog sprints.

## 1. Analysis and Design

| Area | Question | Sprint 1 UML diagram |
|---|---|---|
| **Analysis** | Who uses the system and what do they need? | Context and use case diagrams |
| **Design** | How will the solution store and organize the data? | Class diagram |

**UML** is a visual modeling language. It is not a development method.

## 2. Sprint 1 Modeling

| Question | Category | Diagram | Iteration |
|---|---|---|---:|
| Who uses the Blog? | Analysis | Context diagram | 1 |
| What can the Reader do? | Analysis | Use case diagram | 1 |
| What data does an article contain? | Design | Class diagram | 1 |

### Context Diagram — Iteration 1

```mermaid
flowchart LR
    Reader["Reader"] -->|"Browse and read published articles"| System["Laureates' Blog"]
```

### Use Case Diagram — Iteration 1

```mermaid
flowchart LR
    Reader["Reader"]
    Read["Read a complete published article"]
    Reject["Reject Draft, Pending, or Archived articles"]

    Reader --> Read
    Read -.-> Reject
```

### Static Class Diagram — Iteration 1

```mermaid
classDiagram
    class Article {
        -int id
        -string title
        -string slug
        -string authorName
        -string category
        -text content
        -string status
        -datetime publishedAt
        +isPublished() bool
        +getReadingTime() int
    }
```

## 3. Iteration Rule

The diagram iteration number equals the Sprint number:

```text
Iteration 1 = Sprint 1
Iteration 2 = Sprint 2
Iteration 5 = Sprint 5
```

A new diagram version is created only when the diagram changes. For example:

| Sprint | Status |
|---|---|
| Sprint 1 | Create Iteration 1 |
| Sprint 2 | Keep Iteration 1 if the diagram does not change |
| Sprint 5 | Create Iteration 5 if a new actor or class appears |

Diagrams are never marked **Done**. They can evolve in later sprints.
