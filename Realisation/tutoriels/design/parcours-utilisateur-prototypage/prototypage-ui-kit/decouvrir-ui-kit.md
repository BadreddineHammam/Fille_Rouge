# UI Kit — Professional Social Network

## 1. Purpose

The UI Kit defines the visual rules for the Professional Social Network. It helps all pages look consistent. The design is clear and professional, with blue for important actions and a light background that is easy to read.

## 2. Colors and Text Styles

### Color Palette

| Use | Tailwind CSS Classes | Purpose |
|---|---|---|
| Main color | `bg-blue-600`, `hover:bg-blue-700`, `text-blue-600` | Main buttons, links, and important actions. |
| Main background | `bg-slate-50` | The application's page background. |
| Card background | `bg-white` | Profile cards, posts, and content sections. |
| Main text | `text-slate-900` | Headings, names, and key information. |
| Secondary text | `text-slate-600` | Descriptions and professional details. |
| Muted text | `text-slate-500` | Dates and less important information. |
| Borders | `border-slate-200` | Separates cards, sections, and fields. |

### Profile and Content Labels

| Label | Tailwind CSS Classes |
|---|---|
| Skills | `bg-blue-50 text-blue-700` |
| Education | `bg-violet-50 text-violet-700` |
| Work experience | `bg-emerald-50 text-emerald-700` |
| Job opportunity | `bg-amber-50 text-amber-700` |

### Text Sizes

| Element | Tailwind CSS Classes |
|---|---|
| Main heading (Hero) | `text-3xl sm:text-4xl lg:text-5xl font-bold` |
| Section heading | `text-2xl md:text-3xl font-bold` |
| Card title | `text-lg font-semibold` |
| Regular text | `text-base text-slate-600` |
| Secondary text | `text-sm text-slate-500` |

### Borders and Shadows

- **Cards:** `rounded-xl shadow-sm`.
- **Buttons:** `rounded-lg`.
- **Search fields:** `rounded-lg border border-slate-300`.
- **Profile photos:** `h-16 w-16 rounded-full object-cover`.
- **Cover images:** `rounded-t-xl` for images at the top of a profile card.

## 3. The 4 Main Components

### A. Header / Navbar

**Purpose:** Help users move between the home page, professional profiles, the network directory, posts, and job opportunities. Users can also search for people or topics.

- **On desktop:** The logo is on the left. Navigation links, search, and the user's profile link appear on the same line.
- **On mobile:** The logo and menu button are visible. The links appear in a drop-down menu.
- **Base classes:** `bg-white border-b border-slate-200`, `flex items-center justify-between`, `px-4 py-3`, `max-w-7xl mx-auto`.
- **Responsive:** Use `hidden md:flex` for desktop links and `md:hidden` for the mobile menu button.

### B. Hero Section

**Purpose:** Introduce the professional network and help visitors create a profile, find professionals, or explore job opportunities.

- **On desktop:** A large heading, a short text, and a button appear next to an image of people working together.
- **On mobile:** The content is stacked. The heading and button appear before the image.
- **Base classes:** `bg-blue-50`, `max-w-7xl mx-auto`, `px-4 py-12`, `grid grid-cols-1 md:grid-cols-2 gap-8`, `items-center`.
- **Main button:** `bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-5 py-3`.

### C. Professional Profile Card

**Purpose:** Show a professional's photo, name, job title, short introduction, and skills. Users can open the profile or send a connection request.

- **On desktop:** Show several profile cards in a row.
- **On mobile:** Show one card per row, or two when there is enough space.
- **Base classes:** `bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden`.
- **Profile photo:** `h-16 w-16 rounded-full object-cover`.
- **Content:** Use `p-4`, a name with `text-lg font-semibold text-slate-900`, and details with `text-sm text-slate-500`.
- **Skills:** Show each skill as a small label, for example `bg-blue-50 text-blue-700 rounded-full px-3 py-1`.
- **Actions:** Add buttons such as “View profile” or “Connect”.
- **Responsive grid:** `grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6`.

### D. Footer

**Purpose:** Show extra information, such as the platform name, help links, privacy information, and contact details.

- **On desktop:** Arrange the information in columns or on one line.
- **On mobile:** Stack the items vertically so they are easy to read.
- **Base classes:** `bg-slate-900 text-white border-t border-slate-200`, `px-4 py-8`, `max-w-7xl mx-auto`.
- **Responsive:** `flex flex-col gap-4 md:flex-row md:items-center md:justify-between`.

## 4. Consistency Rules

- Use the same main color for important actions.
- Use the same style for buttons, cards, and fields on every page.
- Use the same heading sizes for the same types of content.
- Add `hover` and `focus` states to make interactions clear.
- Make sure text is easy to read on light backgrounds and that components work well on mobile screens.
- Use clear labels for profile details, skills, posts, and job opportunities.
- Make buttons easy to recognize, especially actions such as “Connect” and “Create a profile”.