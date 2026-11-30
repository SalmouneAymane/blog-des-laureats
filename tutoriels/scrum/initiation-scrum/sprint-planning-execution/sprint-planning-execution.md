# Workshop Technical Sheet — Sprint Planning and Execution

## Project: Music Platform

This plan applies Sprint Planning to the Music Platform described in the Product Backlog. The platform helps listeners discover tracks, play available audio, and keep favorites. This workshop example selects the first two Must stories—catalog browsing and track search—as a focused Sprint Backlog. The team confirms readiness and capacity during Sprint Planning.

## 1. Core concepts

- **Sprint Goal:** A short outcome that gives the team a shared purpose and lets it adapt its plan while keeping user value in view. It describes the value to deliver, not a list of tasks.
- **Sprint Backlog:** The Sprint Goal, the selected Product Backlog items, and the Developers' plan for delivering them. Developers own and update this plan throughout the Sprint.
- **Micro-task rule (1–3 hours):** Split implementation into small tasks with a clear result that can be completed and inspected within a few hours. If a task is larger than three hours, split it; estimates help coordination and are not guarantees.
- **Kanban board:** A visible view of work moving through agreed columns, for example **Ready → In Progress → Review → Done**. WIP limits cap how many items may be active in a column. When a limit is reached, finish or unblock existing work before pulling more work in.
- **Daily Scrum:** A 15-minute Developers' event to inspect progress toward the Sprint Goal and adapt the plan. Each person briefly answers: **What did I complete toward the goal? What will I work on next? Is anything blocking progress?** The team takes detailed problem-solving offline with the people needed; the blocker is recorded and followed up.

## 2. Sprint plan

### Sprint Goal

**Help listeners find music by browsing the available track catalog and searching by title or artist.**

### Selected user stories

These are the first two Must stories in the Music Platform Product Backlog. The Sprint Backlog is a planning proposal; the Developers confirm readiness and capacity before making a Sprint commitment.

| ID | User story | Acceptance outcome |
|---|---|---|
| MUS-1 | As a listener, I want to browse the available track catalog, in order to discover music to play. | The catalog shows available tracks with their agreed identifying details; an empty catalog has a helpful empty state. |
| MUS-2 | As a listener, I want to search tracks by title or artist, in order to find a specific track quickly. | A title or artist query returns matching tracks; a query with no matches shows a clear no-results state. |

### Technical micro-tasks

All estimates are in hours. The Developers should refine assumptions and adjust estimates against the actual catalog, data source, and UI before committing.

| Story | Micro-task | Estimate |
|---|---|---:|
| MUS-1 | Confirm the track fields and availability rules needed by the catalog (for example title, artist, and playable audio). | 1 h |
| MUS-1 | Implement retrieval of available tracks from the agreed data source. | 2 h |
| MUS-1 | Build the responsive catalog view with track title and artist. | 3 h |
| MUS-1 | Add and review the empty-catalog state. | 1 h |
| MUS-2 | Define query behavior for title and artist, including case-insensitive matching. | 1 h |
| MUS-2 | Implement filtering of the available catalog by title or artist. | 2 h |
| MUS-2 | Add the search input and matching-results presentation to the catalog view. | 2 h |
| MUS-2 | Add and review the no-results state using representative queries. | 1 h |

### Working agreement and board

| Column | Meaning | WIP limit |
|---|---|---:|
| Ready | Refined task, dependencies understood, not started | 3 |
| In Progress | Someone is actively implementing the task | 2 |
| Review | Work is ready for peer or trainer review | 2 |
| Done | Acceptance outcome met and integrated | No limit |

Move a task only when it meets the destination column's entry conditions. With two items already In Progress, do not start a third: pair to finish, review, or unblock current work. Review is part of delivery, not a parking area; reviewers should pull from it as capacity opens.

### Definition of Done for this plan

- The catalog displays available tracks and handles an empty catalog.
- Search matches track titles and artist names and handles no matches.
- The catalog and search states work at mobile and desktop widths.
- The change is reviewed, integrated, and starts without a blocking error.

## 3. Daily Scrum: obstacle simulation

**Day 2 update:** A developer reports: “Yesterday I connected the catalog view. Today I planned to finish search. The track data uses `artist_name`, but the search code expects `artist`, so searching by artist returns no matches.”

**Team response:** Record the mismatch as a blocker on the board. The developer and a teammate compare the catalog data contract with the search implementation immediately after the 15-minute Daily Scrum, agree on the canonical field, and update the mapping or query. They replay a title search, an artist search, and a query with no results. The facilitator follows up that day; the team does not start extra work while the active item is blocked. The Daily Scrum stays focused on the goal and the next action rather than turning into a debugging meeting.

## 4. Sprint organization

1. Before planning, refine MUS-1 and MUS-2, confirm the track data source and fields, and identify catalog dependencies such as audio availability.
2. During Sprint Planning, the Developers check capacity, agree on the Sprint Goal, select ready work, and break it into tasks no larger than three hours.
3. Each day, inspect progress on the board, keep WIP within limits, raise blockers, and adapt task order while protecting the Sprint Goal.
4. At the end, demonstrate catalog browsing and search (including empty and no-results states), gather feedback, and use it to inform the next Product Backlog refinement.

The estimates are a planning aid for this workshop, not a commitment about delivery time. The Developers can revise the plan as they learn more.
