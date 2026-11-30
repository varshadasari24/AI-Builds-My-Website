# AI Builds My Website

> **An AI-powered website generator for business owners with strict fact verification and zero hallucination.** Built for the Websites.co.in Full Stack Development internship assignment.

---

## 1. Project Overview

**AI Builds My Website** empowers business owners to generate high-converting, professional, and responsive websites from their raw business materials:
- **PDF documents** (catalogs, service menus, price lists, brochures).
- **Photographs** (storefront signage, interiors, products, team members analyzed with Gemini Vision).
- **Public URLs** (existing website pages, social media profiles, Google Business profiles).
- **Direct Owner Inputs & Price Lists**.

### 🌟 The Golden Rule
> **NEVER INVENT BUSINESS FACTS.** If information is missing, ambiguous, or contradictory, the system asks the user. Facts are strictly attributed to their source. The AI is restricted to verified data for all factual claims (phone numbers, addresses, opening hours, pricing, services, and testimonials).

---

## 2. Key Features

- **Multi-Source Ingestion Pipeline**:
  - Native PDF parsing using `smalot/pdfparser`.
  - Computer Vision analysis via Gemini Vision for signage, menus, and photos.
  - SSRF-safe URL scraping with loopback/private subnet blocking and metadata extraction.
  - Respect for anti-bot restrictions with graceful fallback requesting user confirmation.
- **Fact Verification & Conflict Resolution Engine**:
  - Full source attribution for every extracted business fact (e.g. `PDF: catalog.pdf`, `Website: domain.com`).
  - Status lifecycle: `Verified`, `Unverified`, `Conflicting`, `Requires user confirmation`.
  - Discrepancy detection (e.g. differing phone numbers between website and Google Business).
  - Dedicated side-by-side conflict resolution UI where users choose the true value or enter a verified custom override.
  - Duplicate business prevention based on name and city.
- **AI Website Generation & Interactive Editor**:
  - Structured JSON generation through server-side `GeminiService`.
  - Visual website editor with live iframe preview across Desktop, Tablet, and Mobile viewports.
  - Section reordering and visibility toggles.
  - Section-specific AI regeneration with custom user guidance prompts (e.g., "highlight 24/7 emergency service").
  - Safe Blade component rendering (no raw unescaped JavaScript or arbitrary HTML execution).
- **Public Publication & Analytics**:
  - Unique slug URLs (`/sites/abc-business-city`).
  - Instant publish, unpublish, and publication update.
  - Automatic snapshotting of published state.
  - Real-time page view counter.
- **Multi-Tenant Security**:
  - Full authentication (registration, login, remember me, account settings).
  - Strict tenant isolation using Laravel Policies (`BusinessPolicy`, `WebsitePolicy`).
  - CSRF protection, file upload validation, and rate-limiting on AI endpoints.

---

## 3. Technology Stack

- **Framework**: Laravel 12 / PHP 8.3+
- **Database**: MySQL 8.0 (with SQLite support for in-memory automated tests)
- **Frontend / UI**: Laravel Blade, Tailwind CSS, Alpine.js
- **AI Engine**: Google Gemini API (`gemini-1.5-flash` with Vision) via Laravel HTTP Client
- **Document Processing**: `smalot/pdfparser`
- **Asset Bundler**: Vite 8

---

## 4. Prerequisites

Verify that PHP 8.2+ and Composer are installed on your machine:

```bash
php -v
composer -V
```

Ensure Node.js and NPM are available for asset compilation:

```bash
node -v
npm -v
```

Ensure MySQL server (e.g. MySQL 8.0 service) is running locally on port 3306.

---

## 5. Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone <repo_url>
   cd ai-builds-my-website
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Install JavaScript Dependencies & Build Assets**:
   ```bash
   npm install
   npm run build
   ```

4. **Environment Setup**:
   Copy the example environment configuration:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Create Storage Symlink**:
   ```bash
   php artisan storage:link
   ```

---

## 6. MySQL Database Configuration

1. Create a MySQL database for the project:
   ```sql
   CREATE DATABASE ai_builds_my_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Update your `.env` file with your MySQL credentials:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ai_builds_my_website
   DB_USERNAME=root
   DB_PASSWORD=your_mysql_password
   ```

3. Run migrations:
   ```bash
   php artisan migrate
   ```

---

## 7. Google Gemini API Setup

1. Obtain a free API key from [Google AI Studio](https://aistudio.google.com/).
2. Add your key to your `.env` file:
   ```dotenv
   GEMINI_API_KEY=AIzaSy...your_gemini_key
   GEMINI_MODEL=gemini-1.5-flash
   ```
> **Note**: If `GEMINI_API_KEY` is omitted, the application uses an intelligent deterministic extraction and generation fallback, allowing full offline local development.

---

## 8. Application Startup

Start the Laravel development server:

```bash
php artisan serve
```

Access the application in your browser at:
`http://localhost:8000`

---

## 9. Running Automated Tests

The application features a complete test suite with **28 automated feature and unit tests** covering Authentication, Business CRUD, File Uploads, Web Scraping with SSRF defenses, Fact Verification, Conflict Resolution, Website Generation (mocked Gemini HTTP calls), Section Editing, Regeneration, and Public Publishing.

Run the test suite:

```bash
php artisan test
```

All tests execute against an in-memory SQLite database (`:memory:`) and use `Http::fake()` to ensure tests never burn real API quota.

---

## 10. Deployment Instructions

1. Configure production environment in `.env`:
   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   ```
2. Optimize routes, configs, and views:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Run database migrations:
   ```bash
   php artisan migrate --force
   ```
4. Build assets for production:
   ```bash
   npm run build
   ```
5. Ensure public storage directory is accessible via web server and set proper write permissions on `storage/` and `bootstrap/cache/`.

## Demo Video Link
https://drive.google.com/file/d/11q6L5QKqu852DPw2XtAR8iFYD0nbfxZA/view?usp=sharing
