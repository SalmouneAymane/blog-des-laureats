# Use Cases — Sprint 1 (Iteration 1)

**Phase:** Analysis  
**Iteration:** 1  
**Sprint scope:** US-01 — Read a complete published article

## Diagram

```mermaid
usecase-beta
    actor Visitor("Learner / Visitor (Youssef)")
    systemBoundary "Périmètre : Sprint 1"
    UC111("UC1.1: View the list of published articles")
    UC112("UC1.2: Read a complete published article")
    end
    Visitor --> UC111
    Visitor --> UC112
    UC112 ..> : extend UC111
```
