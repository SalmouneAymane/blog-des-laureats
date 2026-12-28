# Use Case: Visitor (Iteration 1)

**Phase:** Analysis  
**Iteration:** 1  
**Actor:** Learner / Visitor (Youssef)

## Diagram

```mermaid
usecase-beta
    actor Visitor("Learner / Visitor (Youssef)")
    systemBoundary "Published Article Reading"
    UC111("UC1.1: View the list of published articles")
    UC112("UC1.2: Read a complete published article")
    end
    Visitor --> UC111
    UC112 ..> : extend UC111
```
