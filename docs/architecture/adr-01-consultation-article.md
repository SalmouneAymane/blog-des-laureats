# ADR-01: MVC and Service Layer Architecture

- **Status:** Accepted
- **Date:** 2026-12-24

## Contexte

Beginning with Sprint 1, the application must apply article reading rules, including filtering published articles, calculating reading time, and handling missing or inaccessible articles. The resulting solution must remain easy to read, test, and extend across later sprints.

## Options Envisagées

- **Option 1 - Standard MVC with Controller logic:** The Controller quickly becomes large and difficult to test in isolation.
- **Option 2 - MVC with Service and Repository layers:** This adds an extra abstraction over the ORM that is unnecessary at this stage.
- **Option 3 - MVC with a Service Layer (Selected):** This separates HTTP presentation, business rules, and data access responsibilities.

## Décision

We add a **Service Layer** to the **MVC** architecture, resulting in **MVC + Couche Service**:

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur (Présentation)"]
    CTRL --> SVC["Couche Service (Logique métier)"]
    SVC --> MODEL["Modèle (Accès aux données)"]
    MODEL --> DB[("Base de Données")]
    CTRL --> VIEW["Vue (Affichage HTML)"]
```

### Responsabilité de chaque couche

- **Contrôleur:** Receives the user request, delegates the operation to the Service, and returns the appropriate View. It does not contain database queries.
- **Service métier:** Contains the business rules and retrieves the required data through the Model.
- **Modèle:** Represents application data and communicates with the database.
- **Vue:** Formats and presents the returned data as HTML.

## Conséquences

- **Avantages:**
  - Every part of the solution has a clear responsibility.
  - The Controller remains concise and readable.
  - Business rules are isolated in the Service and can be tested independently.
- **Limites:**
  - For very small cases, introducing a Service creates one additional file to maintain.
