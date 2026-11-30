# Workshop Technical Sheet — Sprint Review and Retrospective

## Project: Music Platform

This workshop simulates the close of a Sprint that delivered the first two Must stories from the Music Platform Product Backlog: browsing the available track catalog (MUS-1) and searching by title or artist (MUS-2). The review checks the increment against the agreed Definition of Done, gathers stakeholder feedback, and turns that feedback into backlog changes. The retrospective examines how the team worked and defines measurable improvement actions for the next sprint.

## 1. Two different events

- **Sprint Review (product-oriented):** Developers and stakeholders inspect the increment and discuss what to do next. The focus is the product, its outcomes, and how feedback or changed conditions affect the Product Backlog. It is a working session, not a status report or acceptance ceremony.
- **Sprint Retrospective (team-oriented):** The Scrum Team inspects how the Sprint went, including collaboration, process, tools, and the Definition of Done. It identifies useful changes to improve quality and effectiveness. It is a safe, candid working session, not a performance appraisal.

The Review asks, “What did we build, what did we learn from users, and what should we consider next?” The Retrospective asks, “How did we work together, and what will we change to improve?” Feedback about the product belongs in the Review; improvement of the way the team works belongs in the Retrospective.

## 2. Prepare and run a live Sprint Review

### Before the session

1. Start the application with a known set of available tracks and a clean, usable environment.
2. Verify the increment against the Definition of Done below. Fix or disclose any unmet item; do not present unfinished work as Done.
3. Prepare a short, realistic listener scenario and seed the data needed to show both normal and edge states.
4. Invite stakeholders who can represent listeners or make product decisions. Prepare a way to capture their observations, questions, and suggestions.

### Live demonstration scenario

Demonstrate the working product, not a sequence of explanatory slides:

1. Open the Music Platform as a listener and browse the available track catalog.
2. Point out the track details that support discovery, such as title and artist.
3. Search by a track title and show the matching result.
4. Search by an artist and show matching tracks.
5. Enter a query with no matches and show the clear no-results state. If the catalog is empty, also verify the empty-catalog state.
6. Ask stakeholders what would make track discovery more useful and record their feedback in their own words.

The facilitator keeps the demo focused and invites questions. Developers can explain decisions when useful, while stakeholders interact with the product and discuss value. Slides may support the meeting, but they do not replace the running increment.

### Definition of Done check

| Check | Evidence in the increment |
|---|---|
| MUS-1: available catalog | Catalog shows available tracks with agreed identifying details. |
| Empty state | No available tracks produces a helpful empty state. |
| MUS-2: title and artist search | Queries by title and artist return matching tracks. |
| No-results state | A query with no match displays a clear message. |
| Responsive UI | Catalog and search remain usable at mobile and desktop widths. |
| Quality and integration | Relevant checks pass, changes are reviewed and integrated, and the app starts without a blocking error. |

Only work meeting the team's Definition of Done is included in the Increment. In this simulation, the table represents the evidence the team must show; it should be checked against the actual running build before a real review.

## 3. Feedback and Product Backlog update

### Simulated stakeholder feedback

An external learner tries the catalog and says:

> “I can find a track, but I need to know its genre before deciding what to play. When a search has no results, I also want an easy way to clear the search and see the full catalog again.”

Record the feedback without treating every suggestion as an automatic commitment. Ask follow-up questions about when genre matters and what “easy to clear” should do. The Product Owner considers value, cost, and other priorities, then orders or refines backlog items.

### Proposed backlog adjustments

| Feedback | Product Backlog response |
|---|---|
| Show genre to support choosing a track | Refine MUS-6 (filter tracks by genre) to include displaying each track's genre, if that field is available and useful in discovery. Confirm scope and acceptance criteria before selection. |
| Make it easy to clear a search | Add a candidate story: “As a listener, I want to clear my search, so that I can return to the full catalog.” Define expected behavior and empty-query handling during refinement. |

These are proposed changes from the simulated review, not an automatic Sprint 2 commitment. The Product Owner orders the Product Backlog; the Developers select work for a Sprint based on readiness and capacity.

## 4. Facilitate the Sprint Retrospective

### Suggested structure (45–60 minutes)

1. **Set the stage (5 min):** Restate the purpose, agree on respectful discussion, and invite every voice.
2. **Gather data (10–15 min):** Individually write observations, then share what went well, what was difficult, and what surprised the team. Use concrete examples from the Sprint.
3. **Generate insights (10–15 min):** Look for causes and patterns rather than blame. Ask what helped or hindered flow and quality.
4. **Choose actions (10–15 min):** Select a small number of changes the team can actually try, each with an owner and a measurable check.
5. **Close (5 min):** Confirm owners, measures, and when the actions will be reviewed.

Useful prompts: What helped us deliver the goal? Where did work wait or get reworked? What did we learn about our data or users? What one change would improve the next Sprint?

### Transparent retrospective summary

**What went well:** The team demonstrated both title and artist search using a realistic catalog, and surfaced empty and no-results states during refinement rather than hiding them.

**What was difficult:** A mismatch between `artist_name` in the track data and `artist` in the search implementation delayed artist search. Review readiness also depended on having representative sample tracks available.

**What we learned:** Agreeing on a shared data contract early prevents avoidable rework. Testing with a listener scenario reveals details that are easy to miss when reviewing code alone.

## 5. Improvement action plan for the next sprint

These are proposed team experiments for the next sprint. The team should confirm owners by name during the retrospective and check the measures during the next Sprint Review or Retrospective.

| Priority | Action | Owner | Measure of success |
|---:|---|---|---|
| 1 | Agree and document the track data contract (field names, availability, and optional metadata) before implementation starts. | Developer responsible for data/API, confirmed by the team | Contract is linked from every selected story that reads track data; zero field-name mismatch blockers during the Sprint. |
| 2 | Prepare a shared demo dataset covering multiple artists, title and artist matches, no matches, and an empty catalog. | Developer facilitating demo setup | Dataset is ready before the first review rehearsal; all five catalog/search scenarios can be demonstrated in under 5 minutes. |
| 3 | Reserve a daily review pairing slot and keep the Kanban Review column within its WIP limit. | Developers, rotating daily | Review is requested within one working day of implementation completion; no item remains in Review for more than one working day without an owner or blocker. |

The team can adapt these actions as it learns. At the next retrospective, inspect the measures and decide whether to continue, revise, or stop each experiment.
