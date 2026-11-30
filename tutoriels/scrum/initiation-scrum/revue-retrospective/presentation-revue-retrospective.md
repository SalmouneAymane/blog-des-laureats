---
marp: true
theme: default
paginate: true
size: 16:9
---

# Sprint Review & Retrospective
## Music Platform

**Demonstrate the increment, learn, and improve**

<!--
Today we will close a Sprint for our Music Platform.
We will look at the product with stakeholders and inspect our teamwork separately.
We will turn what we learn into practical next steps.
-->

---

## Introduction

Our Music Platform Sprint delivers a catalog listeners can browse and search by title or artist.

At Sprint close, we demonstrate the working increment, gather feedback, and reflect on how the team worked.

<!--
Our example is a Music Platform with catalog browsing and search.
We will review what the increment delivers to listeners.
We will also identify ways the team can improve its work.
-->

---

## Plan

1. Review the increment.
2. Gather user feedback.
3. Reflect on the Sprint.
4. Choose improvement actions.

<!--
First, we will demonstrate the product and hear from users.
Next, we will reflect on how the Sprint went.
Finally, we will agree on measurable improvements.
-->

---

## Two events, two purposes

| Sprint Review | Sprint Retrospective |
|---|---|
| Product and outcomes | Team process and quality |
| Inspect the Increment with stakeholders | Inspect how the Sprint went |
| Adapt the Product Backlog | Choose ways to work better |

**Review:** What did we build and learn?  
**Retrospective:** How did we work, and what will we change?

<!--
The Review focuses on the product and its value.
The Retrospective focuses on collaboration, process, and quality.
Both help the team adapt, but they answer different questions.
-->

---

## Prepare a live product demo

- Start the working app with representative track data.
- Check each story against the Definition of Done.
- Prepare a realistic listener journey and edge cases.
- Invite stakeholders and capture their observations.

Show the increment directly; slides support the conversation but do not replace the product.

<!--
We prepare the environment and sample data before stakeholders arrive.
We only present work that meets the agreed Definition of Done as complete.
The running product gives stakeholders something real to inspect.
-->

---

## Demonstrate the increment

1. Browse available tracks and identify title and artist.
2. Search by title and show the matching result.
3. Search by artist and show matching tracks.
4. Search for a missing track and show the no-results state.
5. Show the empty-catalog state when no tracks are available.

<!--
The listener begins by exploring the available catalog.
We demonstrate both search paths and the no-results behavior.
An empty catalog is another important state to make clear.
-->

---

## Check the Definition of Done

- Catalog displays available tracks with identifying details.
- Empty catalog and no-results states are understandable.
- Title and artist searches return expected matches.
- Mobile and desktop layouts remain usable.
- Relevant checks pass; work is reviewed, integrated, and starts cleanly.

Only work meeting the team's DoD belongs in the Increment.

<!--
The Definition of Done makes quality expectations visible.
We check the normal path as well as empty and no-match states.
If an item misses a check, we report it honestly instead of calling it Done.
-->

---

## Ask, listen, and record feedback

**External learner:**  
“I need to know a track's genre before choosing it. When search has no results, I want an easy way to clear it and return to the full catalog.”

Ask when genre matters and what clearing search should do. Capture the feedback in the user's words.

<!--
The learner identifies two needs from using the real catalog.
We ask follow-up questions before assuming the solution.
We record the feedback clearly so the Product Owner can consider it.
-->

---

## Turn feedback into backlog options

| Feedback | Product Backlog response |
|---|---|
| Show genre | Refine MUS-6 to consider showing each track's genre. |
| Clear search | Add a candidate story for returning to the full catalog. |

The Product Owner orders and refines the backlog; feedback does not automatically become a Sprint commitment.

<!--
Genre display can be refined alongside the existing genre-filter story.
Clearing a search may become a new user story after its behavior is clarified.
The Product Owner orders the backlog, and the team later plans from ready work.
-->

---

## Retrospective: inspect the way we worked

1. Set a respectful, blameless tone.
2. Gather concrete observations from the Sprint.
3. Look for causes and patterns together.
4. Choose a few actions with owners and measures.
5. Close by confirming follow-up.

<!--
Everyone should be able to speak openly about the Sprint.
We use specific examples to understand what helped or slowed us down.
We finish with a small number of owned experiments.
-->

---

## Honest Sprint summary

**Went well:** We demonstrated title and artist search and included empty states.  
**Difficult:** `artist_name` in the data did not match `artist` in the search code.  
**Learned:** Agreeing on the data contract early can prevent rework; realistic demo data helps reveal gaps.

<!--
We recognize what worked without hiding the delay we experienced.
The field mismatch points to a process improvement, not individual blame.
Representative data helps us validate the experience from a listener's view.
-->

---

## Three improvement actions

| Action | Owner | Measure |
|---|---|---|
| Document track data contract | Data/API developer | Zero field-name mismatch blockers |
| Prepare shared demo dataset | Demo facilitator | Five scenarios ready; demo under 5 minutes |
| Pair on reviews daily | Developers, rotating | Review within one day; no unowned queue item |

Confirm named owners during the Retrospective and inspect the measures next Sprint.

<!--
These actions target the data mismatch, demo readiness, and review flow.
Each action has an owner and a result the team can check.
We will review the measures and adjust the experiments next Sprint.
-->

---

## Close the loop

**Review** → demonstrate, discuss feedback, adapt the Product Backlog  
**Retrospective** → reflect, choose actions, improve how we work

The team carries learning forward while the Product Owner orders product work.

<!--
The Review helps us decide what product value to explore next.
The Retrospective helps us improve the way we deliver that value.
Together they give the next Sprint a stronger starting point.
-->
