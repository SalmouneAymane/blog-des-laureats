# Static Class Diagram: Article (Iteration 1)

**Phase:** Design  
**Iteration:** 1  
**Sprint scope:** US-01 - Read a complete published article

## Purpose

This static class diagram represents the `Article` business entity required by UC1.1 and UC1.2. It contains only domain data and does not include controller, service, model, or view implementation classes.

## Diagram

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```
