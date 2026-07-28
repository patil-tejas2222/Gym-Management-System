# Design Document: Gym Landing Page

## Overview

Ek single-page PHP landing page (`landing.php`) jo existing gym project ke saath integrate hogi. Saari information — hero, services/membership, about/why-choose-us, testimonials, aur contact form — ek hi page par smooth scroll ke saath present hogi. Existing CSS (`style.css`), Bootstrap 5, aur project ke components (header, footer) reuse honge.

---

## Architecture

```mermaid
graph TD
    A[landing.php] --> B[header.php - Navbar with anchor links]
    A --> C[#hero - Hero Section]
    A --> D[#services - Membership Plans]
    A --> E[#about - Why Choose Us]
    A --> F[#testimonials - Member Testimonials]
    A --> G[#contact - Contact / Feedback Form]
    A --> H[footer.php - Footer]
    A --> I[CSS: bootstrap.min.css + style.css + landing-custom CSS]
    A --> J[JS: bootstrap.bundle.min.js + tiny-slider.js + custom.js]
```

---

## Sequence Diagrams

### User Page Load Flow

```mermaid
sequenceDiagram
    participant Browser
    participant landing.php
    participant conn.php
    participant DB

    Browser->>landing.php: GET /landing.php
    landing.php->>conn.php: include (DB connection)
    conn.php->>DB: mysqli_connect()
    DB-->>conn.php: connection object
    landing.php-->>Browser: Full HTML page (all sections)
    Browser->>Browser: Render sections, init tiny-slider
```

### Contact Form Submission Flow

```mermaid
sequenceDiagram
    participant User
    participant landing.php
    participant DB

    User->>landing.php: POST (name, email, mobile, message, rating)
    landing.php->>DB: INSERT INTO feedback (...)
    DB-->>landing.php: success/error
    landing.php-->>User: JS alert + redirect to #contact
```

---

## Components and Interfaces

### Component 1: Sticky Navbar (header reuse)

**Purpose**: Page ke top par fixed rahega, anchor links se sections par scroll karega.

**Interface** (HTML structure):
```html
<nav class="custom-navbar navbar navbar-expand-md navbar-dark sticky-top">
  <a href="#hero">Home</a>
  <a href="#services">Services</a>
  <a href="#about">About</a>
  <a href="#testimonials">Testimonials</a>
  <a href="#contact">Contact</a>
</nav>
```

**Responsibilities**:
- Existing `custom-navbar` CSS class use karega (green background #3b5d50)
- `sticky-top` Bootstrap class se page scroll par visible rahega
- Anchor `href="#section-id"` se smooth scroll hoga

---

### Component 2: Hero Section (`#hero`)

**Purpose**: Page ka first impression — gym name, tagline, CTA button, aur hero image.

**Interface**:
```html
<section id="hero" class="hero">
  <div class="container">
    <div class="row justify-content-between">
      <div class="col-lg-5 intro-excerpt">
        <h1>Transform Your Body</h1>
        <p>Tagline text</p>
        <a href="#services" class="btn btn-secondary">View Plans</a>
        <a href="#contact" class="btn btn-white-outline">Contact Us</a>
      </div>
      <div class="col-lg-7 hero-img-wrap">
        <img src="images/gym-hero.png" class="img-fluid">
      </div>
    </div>
  </div>
</section>
```

**Responsibilities**:
- Existing `.hero` CSS class use karega (green background)
- CTA buttons anchor links honge (same-page navigation)

---

### Component 3: Services / Membership Plans (`#services`)

**Purpose**: Teen membership plans dikhana — Basic, Standard, Premium.

**Interface**:
```html
<section id="services" class="product-section">
  <div class="container">
    <div class="row">
      <!-- Section title col -->
      <!-- Plan cards: Basic ($30), Standard ($50), Premium ($80) -->
    </div>
  </div>
</section>
```

**Responsibilities**:
- Existing `.product-section` aur `.product-item` CSS reuse
- services.php se content liya gaya hai

---

### Component 4: About / Why Choose Us (`#about`)

**Purpose**: Gym ki USPs dikhana — Certified Trainers, Modern Equipment, Diet Support, Flexible Timing.

**Interface**:
```html
<section id="about" class="why-choose-section">
  <div class="container">
    <div class="row justify-content-between">
      <div class="col-lg-6">
        <!-- Features grid (4 items) -->
      </div>
      <div class="col-lg-5">
        <!-- Bootstrap carousel with gym images -->
      </div>
    </div>
  </div>
</section>
```

**Responsibilities**:
- index.php ka "Why Join Our Gym" section + about.php ka carousel combine karega
- Existing `.why-choose-section`, `.feature` CSS reuse

---

### Component 5: Testimonials (`#testimonials`)

**Purpose**: Member reviews dikhana tiny-slider carousel mein.

**Interface**:
```html
<section id="testimonials" class="testimonial-section">
  <!-- Existing testimonial slider markup from index.php -->
</section>
```

**Responsibilities**:
- index.php se existing testimonial slider markup copy hoga
- `tiny-slider.js` se initialize hoga

---

### Component 6: Contact Form (`#contact`)

**Purpose**: Feedback/contact form with star rating, PHP POST handling.

**Interface**:
```html
<section id="contact" class="untree_co-section">
  <div class="container">
    <form method="POST" action="landing.php#contact">
      <!-- name, mobile, email, star-rating, message, submit -->
    </form>
  </div>
</section>
```

**Responsibilities**:
- contact.php ka form aur PHP logic reuse
- POST submit hone par same page par redirect (`landing.php#contact`)
- Star rating CSS contact.php se liya gaya

---

## Data Models

### Feedback Form Data

```php
// POST fields
$mName_val    = $_POST["mname"];     // string, required
$mEmail_val   = $_POST["memail"];    // string (email), required
$mcontact_val = $_POST["mmobile"];   // number, required
$mmsg_val     = $_POST["mmessage"];  // string, required
$mrating_val  = $_POST["rating"];    // int 1-5, required

// DB Insert
INSERT INTO feedback (name, email, contact, msg, rating)
VALUES (?, ?, ?, ?, ?)
```

**Validation Rules**:
- Saare fields required hain (HTML5 `required` attribute)
- Email field `type="email"` validation
- Rating 1-5 star radio buttons

---

## Page Layout (Section Order)

```
┌─────────────────────────────────────┐
│  Sticky Navbar (anchor links)       │
├─────────────────────────────────────┤
│  #hero    - Hero + CTA              │
├─────────────────────────────────────┤
│  #services - Membership Plans       │
├─────────────────────────────────────┤
│  #about   - Why Choose Us + Carousel│
├─────────────────────────────────────┤
│  #testimonials - Member Reviews     │
├─────────────────────────────────────┤
│  #contact - Feedback Form           │
├─────────────────────────────────────┤
│  Footer                             │
└─────────────────────────────────────┘
```

---

## Key Functions with Formal Specifications

### Function 1: handleContactForm()

```php
// PHP logic at top of landing.php
function handleContactForm($connection, $POST): void
```

**Preconditions:**
- `$_SERVER['REQUEST_METHOD'] === 'POST'`
- `isset($_POST['btnSubmit'])` is true
- `$connection` is a valid mysqli connection object
- All required POST fields are present and non-empty

**Postconditions:**
- On success: record inserted in `feedback` table, JS alert shown, redirect to `landing.php#contact`
- On failure: error message displayed
- No XSS: output is escaped before display

**Loop Invariants:** N/A (no loops)

---

### Function 2: Smooth Scroll Initialization

```javascript
// In custom.js or inline script
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelector(this.getAttribute('href'))
      .scrollIntoView({ behavior: 'smooth' });
  });
});
```

**Preconditions:**
- DOM is fully loaded
- All section IDs exist in the page

**Postconditions:**
- Click on any anchor link smoothly scrolls to target section
- No page reload occurs

---

### Function 3: Testimonial Slider Init

```javascript
// tiny-slider initialization (existing custom.js pattern)
tns({
  container: '.testimonial-slider',
  items: 1,
  autoplay: true,
  nav: true,
  navPosition: 'bottom',
  controlsContainer: '#testimonial-nav'
});
```

**Preconditions:**
- `tiny-slider.js` is loaded
- `.testimonial-slider` container exists in DOM

**Postconditions:**
- Slider auto-plays with navigation controls
- Prev/next buttons functional

---

## Error Handling

### Error Scenario 1: DB Insert Failure

**Condition**: `mysqli_query()` returns false
**Response**: `echo "Error: " . mysqli_error($connection);`
**Recovery**: User sees error message, can retry form submission

### Error Scenario 2: Missing POST Fields

**Condition**: Form submitted without required fields
**Response**: HTML5 browser-level validation prevents submission
**Recovery**: User fills required fields

### Error Scenario 3: Image Not Found

**Condition**: Referenced image file doesn't exist in `/images/`
**Response**: Browser shows broken image placeholder
**Recovery**: Fallback `alt` text provided on all `<img>` tags

---

## Testing Strategy

### Unit Testing Approach

- PHP form handler: Test with valid POST data → expect DB insert success
- PHP form handler: Test with missing fields → expect no insert (HTML5 validation)
- Verify `$page` variable set correctly for navbar active state

### Integration Testing Approach

- Load `landing.php` in browser → verify all 6 sections render
- Click each navbar anchor → verify smooth scroll to correct section
- Submit contact form → verify DB record created + redirect
- Resize to mobile (375px) → verify responsive layout

### Manual Visual Testing

- Verify sticky navbar stays visible on scroll
- Verify testimonial slider auto-plays
- Verify Bootstrap carousel in About section works
- Verify hero image loads correctly

---

## Performance Considerations

- Saari CSS/JS files already local hain (Bootstrap, tiny-slider) — no extra CDN calls except Font Awesome
- Images already exist in `/images/` folder — no new downloads needed
- Single page = single HTTP request for HTML (vs multiple page navigations)
- Smooth scroll is CSS/JS native — no extra library needed

---

## Security Considerations

- Contact form mein SQL injection risk hai (existing code uses direct string interpolation)
- Recommendation: Use `mysqli_real_escape_string()` ya prepared statements for all POST values
- No sensitive data exposed in landing page HTML
- `$page` variable set to `"landing"` for navbar active state

---

## Dependencies

| Dependency | Source | Purpose |
|---|---|---|
| Bootstrap 5 | `css/bootstrap.min.css`, `js/bootstrap.bundle.min.js` | Layout, navbar, carousel |
| Font Awesome 6 | CDN | Icons (social, chevrons) |
| tiny-slider | `css/tiny-slider.css`, `js/tiny-slider.js` | Testimonial slider |
| custom.js | `js/custom.js` | Existing JS init |
| style.css | `css/style.css` | Custom gym theme |
| conn.php | `conn.php` | DB connection for contact form |
| header.php | `header.php` | Navbar (modified for anchor links) |
| footer.php | `footer.php` | Footer |
