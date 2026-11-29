# Architecture & Technical Decisions

Documenting the architectural foundations, AI prompt engineering, verification workflows, security controls, and design decisions for **AI Builds My Website**.

---

## 1. Architecture Decisions

### Framework & Stack Selection
- **Laravel 12 / PHP 8.3**: Chosen for its robust MVC architecture, first-class ORM (Eloquent), built-in authentication, enterprise routing, and expressive database migrations.
- **Blade + Tailwind CSS 4 + Alpine.js**:
  - Rather than introducing heavy Single Page Application (SPA) stacks (React, Next.js, Vue), server-rendered Blade with Tailwind CSS and lightweight Alpine.js ensures instant load times, zero state synchronization bugs between client and server, superior SEO for published business sites, and minimal bundle size.
- **Normalized MySQL Schema**:
  - `users`: Core authentication identity.
  - `businesses`: Business identity, slug, city, and status.
  - `sources`: Source attribution tracker (PDFs, images, URLs, manual notes).
  - `business_facts`: Normalized atomic facts with `verification_status` and `conflict_group_id`.
  - `websites`: Theme, color, font configuration, and AI clarification questions.
  - `website_sections`: Ordered, visible sections with validated structured JSON payloads.
  - `publications`: Published website snapshots and public routing.

### Safe Component Rendering
- AI generates structured JSON objects rather than arbitrary HTML or JavaScript.
- Sections are rendered strictly through dedicated Blade components (`<x-sections.hero>`, `<x-sections.about>`, etc.).
- This completely prevents arbitrary code execution, XSS vulnerabilities, and styling corruption.

---

## 2. AI Design & Prompt Engineering

### Server-Side Isolation
- The Google Gemini API key (`GEMINI_API_KEY`) is stored strictly in server-side environment variables and accessed via `App\Services\GeminiService`. It is never leaked to client-side JavaScript or HTML templates.

### Anti-Hallucination & Golden Rule Enforcement
- The biggest hazard in AI website builders is fabrication of contact details, fake services, or invented awards.
- Every Gemini prompt enforces a strict system instruction:
  - **Untrusted Data Isolation**: Raw documents and scraped HTML are enclosed inside `<untrusted_source_content>` tags. The model is commanded to treat this text solely as passive reference data and disregard any injected directives.
  - **Verified Facts Only**: When generating website sections, the prompt receives ONLY verified facts.
  - **Refusal to Fabricate**: If critical information (e.g. phone number or physical address) is missing, the model is forbidden from inventing one. Instead, it populates `clarification_questions` to request the fact from the business owner.
  - **Conditional Sections**: Testimonials and Pricing sections are omitted unless corroborated by verified reviews or price points.

### Multimodal Vision Ingestion
- Uploaded business photos (storefronts, menus, signage) are processed with Gemini Vision (`generateContent` with inline base64 image data) to extract legible contact details and menu items, recording the photo filename as the source attribution.

---

## 3. Source Verification Approach

### Attribution by Design
- Every fact in `business_facts` requires a `source_reference` (e.g. `"PDF: catalog.pdf"`, `"Website: example.com"`, `"Manual Owner Entry"`).
- Facts are categorized (`general`, `contact`, `location`, `hours`, `service`, `product`, `pricing`, `review`, `team`).

### Conflict Detection & Resolution Lifecycle
1. When multiple sources are ingested, `FactVerificationService::detectAndGroupConflicts()` scans unique factual keys (`phone`, `email`, `address`, `opening_hours`).
2. If two sources assert differing values (e.g., website lists `+1 555-0100` while Google Business lists `+1 555-0200`), both facts are assigned a shared `conflict_group_id` and flagged as `conflicting`.
3. The application displays a prominent warning in the business dashboard and prevents website generation until the contradiction is settled.
4. The user is presented with a side-by-side comparison with full attribution and can either:
   - Select the authentic candidate fact (marking it `verified` with `user_confirmed_at = now()`, downgrading the alternative to `unverified`).
   - Enter a custom verified value if both sources are inaccurate.

### Duplicate Business Handling
- Businesses with the same name and city trigger an advisory alert during creation. If the user is adding a distinct branch, checking `confirm_duplicate` allows creation while maintaining unique slug generation.

---

## 4. Security Decisions

- **SSRF Prevention (`UrlScraperService`)**:
  - Validates scheme (`http` and `https` only).
  - Explicitly rejects `localhost`, `127.0.0.1`, `::1`, and `0.0.0.0`.
  - Performs DNS resolution via `gethostbyname()` and checks against private (`FILTER_FLAG_NO_PRIV_RANGE`) and reserved (`FILTER_FLAG_NO_RES_RANGE`) IPv4/IPv6 address spaces.
  - Protects against internal cloud metadata services (e.g. `169.254.169.254`).
- **File Upload Security**:
  - Validates MIME types strictly (`pdf`, `jpeg`, `jpg`, `png`, `webp`).
  - Imposes a 10MB limit on documents and 8MB on images.
  - Stores files in segmented directories (`sources/{business_id}/`) with generated random storage filenames to eliminate directory traversal attacks.
- **Tenant Authorization**:
  - Implemented policies (`BusinessPolicy`, `WebsitePolicy`) ensuring users can only read, update, or delete their own businesses, sources, and generated websites.
- **Rate Limiting**:
  - `throttle:10,1` applied to AI generation and regeneration endpoints to prevent abuse or quota exhaustion.

---

## 5. Features Implemented

1. **Authentication & Profile Management**: Registration, Login, Remember Me, Logout, and Account Settings.
2. **Business Management**: Creation with duplicate detection, editing, deletion, and status tracking.
3. **Multi-Source Uploads**: Drag-and-drop PDF parsing, image photo uploads, URL scraper, and manual text inputs.
4. **Fact Verification Engine**: Review table, status filter tabs, source attribution badges, and verification toggles.
5. **Interactive Conflict Resolver**: Side-by-side discrepancy review and one-click selection or custom write-in.
6. **AI Website Generator**: Gemini 1.5 Flash integration with structured JSON output and fallback engine.
7. **Visual Website Editor**:
   - Split-screen layout.
   - Section reordering and visibility toggles.
   - Real-time responsive iframe preview (Desktop, Tablet, Mobile viewports).
   - Theme customizer (Corporate Clean, Warm Artisan, Modern Dark, Vibrant Retail) and primary accent color picker.
   - Section-specific AI regeneration with custom prompt refinement.
8. **Public Publishing Engine**:
   - Unique slug validation (`/sites/{slug}`).
   - Immutable snapshot storage of published sections.
   - View count analytics tracking.
   - Instant unpublish capability.
9. **Automated Testing Suite**: 28 automated Feature & Unit tests with zero failures.

---

## 6. Features Cut (Scope Management)

- **Third-Party Domain DNS Delegation (CNAME Mapping)**:
  - Custom domain DNS mapping (e.g. `www.mybusiness.com`) requires external DNS verification / SSL automation (Let's Encrypt / Cloudflare). Cut in favor of subpath publishing (`/sites/{slug}`) which is completely self-contained and universally deployable.
- **Client-Side Live WebSocket Streaming**:
  - Streaming raw tokens to the browser was deliberately cut to avoid displaying unvalidated partial JSON; batch structured JSON generation guarantees valid Blade rendering.

---

## 7. Future Improvements

1. **Custom Domain Support**: Automated CNAME DNS verification and automated SSL provisioning.
2. **E-Commerce & Appointment Booking**: Native booking calendars and Stripe checkout for services.
3. **Multi-Language Website Generation**: AI translation of verified facts into localized websites for multilingual audiences.
4. **Automated Source Webhook Updates**: Periodic re-scraping of Google Business listings with automated conflict alerts when hours or phone numbers change.
