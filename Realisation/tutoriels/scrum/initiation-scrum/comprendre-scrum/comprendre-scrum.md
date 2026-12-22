# Understanding Agile & the Scrum Framework

---

## 1. The Paradigm Shift: V-Model vs. Agile

| Dimension | Traditional V-Model (Waterfall) | Iterative Agile Approach |
| :--- | :--- | :--- |
| **Workflow** | Linear and sequential (Specifications → Design → Code → Test). | Iterative and incremental (short **Sprints** of 1–4 weeks). |
| **Change** | Rigid; late changes are costly and require heavy renegotiation. | Welcomed; requirements adapt continuously to user feedback. |
| **Delivery** | Single "Big Bang" release at the very end of the project. | Frequent delivery of working, tested software increments. |
| **Risk** | High; validation happens late, risking a mismatch with real needs. | Low; continuous inspection catches issues early. |

---

## 2. The 4 Values of the Agile Manifesto

The Agile Manifesto is a document that explains the main values and principles developers should follow.

1. **Individuals and interactions** over processes and tools.
2. **Working software** over comprehensive documentation.
3. **Customer collaboration** over contract negotiation.
4. **Responding to change** over following a plan.

---

## 3. The 3 Empirical Pillars of Scrum

- **Transparency:** Everyone shares a clear view of the work, progress, and goals through the Product Backlog, Sprint Backlog, and Definition of Done.
- **Inspection:** Artifacts and progress toward the Sprint Goal are checked regularly to detect deviations early.
- **Adaptation:** If inspection reveals an issue or a shifting need, the process or product is adjusted immediately to minimize further deviation.

---

## 4. The 3 Scrum Roles

| Role | Core Responsibility | Example (*Music Platform* Project) |
| :--- | :--- | :--- |
| **Product Owner (PO)** | Maximizes product value, defines the vision, and prioritizes the **Product Backlog**, a list of everything that needs to be done in a project. | Prioritizes *music search and playback* ahead of *social playlists* or *premium subscriptions*. |
| **Scrum Master (SM)** | Coaches the team on Scrum rules, facilitates events, and removes blockers. | Ensures Daily Scrums stay under 15 minutes and resolves environment setup delays. |
| **Developers** | Cross-functional builders who design, code, test, and deliver the **Increment**. | Builds the music catalog, audio API, and responsive player interface. |

---

## 5. The 5 Scrum Events (Inside a 2-Week Sprint)

1. **The Sprint (Container Event — 1 to 4 weeks):** Fixed timebox where a usable, potentially releasable **Increment** is created.
2. **Sprint Planning (Maximum 8 hours for a 1-month Sprint):** Defines *why* the Sprint is valuable (Sprint Goal), *what* backlog items will be built, and *how* the work will be executed.
3. **Daily Scrum (15 minutes per day):** Developers synchronize progress toward the Sprint Goal and adapt their daily plan.
4. **Sprint Review (Maximum 4 hours):** The team demonstrates the working Increment to stakeholders and gathers feedback to adapt the Product Backlog.
5. **Sprint Retrospective (Maximum 3 hours):** The team inspects its own workflow, tools, and collaboration to identify improvements for the next Sprint.

---

## 6. Increment & Definition of Done (DoD)

- **Increment:** A concrete, usable stepping stone toward the Product Goal that builds upon all prior Increments.
- **Definition of Done (DoD):** A formal quality checklist every item must meet before being considered complete.
  - **Example DoD for the music platform:** Code peer-reviewed, unit and feature tests passing, audio playback and responsive UI verified, zero critical bugs, and deployed to staging.

---

## 7. Concrete Example: Sprint 1 on the Professional Social Network

### Product Goal

Deliver a professional social networking platform where users can create professional profiles, connect with other professionals, share content, and discover job opportunities.

### Sprint 1 Goal

"Allow users to register, log in, and create their professional profiles with their skills, education, and work experience."

### Sprint Backlog: Selected User Stories

1. As a visitor, I can create an account so that I can join the professional network.
2. As a user, I can log in and log out so that I can access my account securely.
3. As a user, I can create and edit my professional profile so that other professionals can discover me.
4. As a user, I can add my skills, education, and work experience to showcase my professional background.

### Sprint 1 Outcome

At the Sprint Review, the team demonstrates a working MVP where users can register, log in, and create or update their professional profiles with their skills, education, and work experience, meeting all DoD criteria.
