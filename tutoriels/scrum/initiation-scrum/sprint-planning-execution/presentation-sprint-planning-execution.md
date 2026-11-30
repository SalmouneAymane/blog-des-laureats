---
marp: true
theme: default
paginate: true
size: 16:9
---

# Sprint Planning & Execution
## Music Platform

**From a shared goal to visible daily progress**

<!--
Today I will explain how a team plans and manages a Sprint.
Our example is a music platform for discovering tracks.
We will follow the work from planning through the Daily Scrum.
-->

---

## Presentation plan

1. Set the Sprint Goal and select user stories.
2. Break stories into 1–3 hour technical tasks.
3. Organize work with a Kanban board and WIP limits.
4. Use the Daily Scrum to identify and resolve blockers.

<!--
First, we will agree on the outcome and the work selected for the Sprint.
Next, we will see how stories become small technical tasks.
Finally, we will look at daily coordination and a practical blocker.
-->

---

## What Sprint Planning decides

- **Sprint Goal:** the valuable outcome we want to achieve together.
- **Sprint Backlog:** selected stories plus the Developers' delivery plan.
- **Micro-tasks:** small steps, each estimated at **1–3 hours**.

The team selects work based on readiness and capacity. Estimates guide coordination; they are not promises.

<!--
Planning gives the team a clear direction for the Sprint.
The Sprint Backlog combines selected stories with a delivery plan.
Small estimates help the team coordinate and adapt as it learns.
-->

---

## Keep the goal visible

> Help listeners find music by browsing the available track catalog and searching by title or artist.

The goal gives the team direction. Task order can change as new information appears, while the team keeps working toward the same user outcome.

<!--
This goal focuses on helping listeners find music.
It brings catalog browsing and search together under one outcome.
The team can change task order while keeping this goal in view.
-->

---

## Selected user stories

**MUS-1 — Browse the catalog**  
As a listener, I want to browse the available track catalog, in order to discover music to play.

**MUS-2 — Search tracks**  
As a listener, I want to search tracks by title or artist, in order to find a specific track quickly.

<!--
MUS-1 gives listeners a way to explore the available catalog.
MUS-2 helps them locate a track by title or artist.
Both stories support the Sprint Goal of music discovery.
-->

---

## MUS-1 — Make discovery possible

| Technical task | Estimate |
|---|---:|
| Confirm track fields and availability rules | 1 h |
| Retrieve available tracks from the data source | 2 h |
| Build the responsive catalog view | 3 h |
| Add the empty-catalog state | 1 h |

Show the details listeners need to recognize a track, such as its title and artist.

<!--
First, the team agrees on which track fields are available.
Then it retrieves playable tracks and presents them clearly.
An empty state tells listeners what to expect when no tracks are available.
-->

---

## MUS-2 — Find a track quickly

| Technical task | Estimate |
|---|---:|
| Define title and artist query behavior | 1 h |
| Filter tracks by title or artist | 2 h |
| Add search input and results presentation | 2 h |
| Add a no-results state | 1 h |

**Done means:** browsing and search work, empty states are clear, and the change is reviewed and integrated.

<!--
Search should match both titles and artist names.
The no-results state makes an unsuccessful search understandable.
The work is complete when it is reviewed and integrated.
-->

---

## Kanban makes flow visible

| Ready | In Progress | Review | Done |
|---|---|---|---|
| Refined and unstarted | Being implemented | Ready for feedback | Accepted and integrated |

**WIP limits:** Ready 3 · In Progress 2 · Review 2

At the limit, help finish or unblock current work before pulling another task. Review work should keep moving toward Done.

<!--
The board shows where every task is in the workflow.
WIP limits keep the team from starting more work than it can finish.
When a column is full, the team helps move existing work forward.
-->

---

## Daily Scrum: three questions

1. What did I complete toward the Sprint Goal?
2. What will I work on next?
3. Is anything blocking progress?

The 15-minute event inspects progress and adapts the plan. Take detailed problem-solving offline with the people needed.

<!--
These three questions keep the Daily Scrum focused on progress.
The team identifies blockers and decides the next useful action.
Detailed debugging happens afterward with the right people.
-->

---

## Example: remove a data mismatch blocker

**Blocker:** Track data uses `artist_name`, while search expects `artist`, so artist queries return no matches.

**After the Daily Scrum:** Two teammates agree on the canonical field, correct the mapping or query, then check a title search, an artist search, and a query with no results.

Record the blocker, name an owner, and follow up the same day. Keep WIP steady until the blocked item can move.

<!--
The field-name mismatch prevents artist searches from working.
Two teammates agree on the data contract and fix the mapping.
They verify title search, artist search, and the no-results case.
-->

---

## A simple sprint rhythm

**Plan** → agree on goal, ready stories, and small tasks  
**Daily** → inspect the board, surface blockers, adapt  
**Review** → demonstrate catalog browsing and search; collect feedback

The detailed task list is a plan the Developers update as they learn.

<!--
Planning sets the goal and prepares small, clear tasks.
Daily coordination helps the team adapt and handle blockers.
The Sprint Review demonstrates the result and gathers feedback.
-->
