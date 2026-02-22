# 18 - WEBSITE STRUCTURE AND INFORMATION ARCHITECTURE

## Early Alpha Engineering | Production Document
### "The website is the lab's digital front door."

---

## TABLE OF CONTENTS

1. Home Page Sections
2. Programs Page
3. About / Story Page
4. FAQ Page
5. Blog / Resources Section
6. SEO Strategy
7. Conversion Optimization Elements
8. Technical Specifications

---

## 1. HOME PAGE SECTIONS

The home page follows a narrative arc: Philosophy > Transformation > Programs > Results > Community > Apply. Each section moves the parent from curiosity to conviction to action.

### Section 1: HERO / PHILOSOPHY

**Purpose:** Instantly communicate what Early Alpha is and why it exists. Differentiate from every other robotics school in 5 seconds.

**Content:**
- Headline: "We create builders, not consumers."
- Subheadline: "Robotics and AI workshops where children learn to think, build, and shape technology -- not just use it."
- Primary CTA button: "Apply for a Trial Session" (electric blue, high contrast)
- Secondary CTA: "Watch Our Story" (text link, plays embedded video)

**Visual Direction:**
- Full-width hero image or looping video (5 seconds, no sound autoplay)
- Content: close-up of a child's hands assembling a circuit board, shallow depth of field, natural light
- Dark overlay on image, white text
- No stock photography. Real Early Alpha students only.
- Minimal layout: headline centered, generous whitespace

**Mobile behavior:**
- Image crops to portrait orientation
- CTAs stack vertically
- Text size increases for readability

---

### Section 2: TRANSFORMATION

**Purpose:** Show the before/after. What changes when a child joins Early Alpha.

**Content:**

**Heading:** "From curious to capable."

**Three transformation columns:**

| Before | After |
|--------|-------|
| Watches YouTube tutorials | Builds working machines |
| Afraid to try new things | Presents projects to an audience |
| Consumes technology passively | Designs and controls technology |

**Supporting text:** "In 6 months, your child will have built 15+ projects, earned engineering skills, and gained the confidence to solve problems independently."

**Visual Direction:**
- Clean two-column layout (Before on left in muted tones, After on right in brand colors)
- One large photo below the columns: a student at the Showcase phase, presenting confidently
- Subtle animation on scroll: columns slide in from sides

**CTA:** "See Our Programs" (scroll link to next section)

---

### Section 3: PROGRAMS

**Purpose:** Show what is available. Clear, structured, no confusion.

**Content:**

**Heading:** "Programs designed for every stage of growth."

**Program Cards (3-4 cards):**

**Card 1: Explorers Program**
- Ages: 8-10
- Focus: Fundamentals -- circuits, basic code, first builds
- Format: Weekly 2-hour sessions
- Visual: icon of a compass or magnifying glass (minimal, line art)

**Card 2: Builders Program**
- Ages: 10-13
- Focus: Integration -- sensors, motors, autonomous systems
- Format: Weekly 2-hour sessions
- Visual: icon of interlocking gears

**Card 3: Engineers Program**
- Ages: 13-16
- Focus: Complexity -- 3D design, algorithms, multi-system builds
- Format: Weekly 2.5-hour sessions
- Visual: icon of a blueprint/schematic

**Card 4: Founders Program**
- Ages: 15-18
- Focus: Innovation -- original projects, leadership, competitions
- Format: Weekly 2.5-hour sessions + Founder Circle bi-weekly
- Visual: icon of a rocket or launchpad

**Each card includes:**
- Age range
- 1-sentence description
- "Learn More" link to Programs page
- Subtle hover animation (card lifts slightly, shadow deepens)

**CTA:** "Find the Right Program" (links to Programs page)

**Visual Direction:**
- Cards on a light gray background
- Navy card borders, white interior
- Consistent iconography (line art, electric blue)
- Grid layout: 2x2 on desktop, vertical stack on mobile

---

### Section 4: RESULTS

**Purpose:** Prove that it works. Social proof and tangible outcomes.

**Content:**

**Heading:** "What parents and children say."

**Testimonial carousel (3-5 testimonials):**

Format per testimonial:
- Parent quote (2-3 sentences max)
- Parent first name + child's age
- One line about the child's journey: "Enrolled 8 months ago. Now at Builder level."

**Example testimonials:**
> "After 3 months, my son started explaining to me how the elevator in our building works. He went from consuming screens to questioning how everything is built." -- Ioana M., parent of a 10-year-old

> "The confidence change was immediate. She came home after the first session and said she wants to build a robot that waters our plants." -- Mihai D., parent of an 8-year-old

**Results in Numbers (4 metrics displayed):**
- "200+ projects built by our students"
- "95% parent satisfaction rate"
- "85% of students advance a level within 6 months"
- "40+ students in our community"
(Update these numbers as they become real. Use projections initially marked clearly.)

**Visual Direction:**
- Testimonials on dark navy background, white text, clean sans-serif
- Numbers section below: large numerals (electric blue), supporting text (white)
- Carousel navigation: minimal dots, no arrows
- Optional: small parent photo (circular, grayscale) next to quote

**CTA:** "Join Our Community" (scroll to next section)

---

### Section 5: COMMUNITY

**Purpose:** Show that Early Alpha is more than workshops. It is a tribe.

**Content:**

**Heading:** "A community of builders."

**Body text:** "Early Alpha is not just a weekly session. It is a growing community of families who believe in intentional education. Maker nights. Parent workshops. Founder circles. Semester showcases. Your child joins a tribe."

**Community features (icon + short text):**
- Private parent community
- Monthly Maker Nights
- Semester showcases
- Ambassador program
- Alumni network

**Photo grid:** 4-6 images from community events (Maker Night, Showcase, Open Lab)

**Visual Direction:**
- Light background, clean grid of photos
- Icons in electric blue, text in graphite
- Photos: candid, warm lighting, real people, brand photography style

**CTA:** "Experience It Yourself" (links to Apply/Trial)

---

### Section 6: APPLY

**Purpose:** Convert. Simple, clear, low-friction application.

**Content:**

**Heading:** "Start with a trial session."

**Body text:** "The best way to understand Early Alpha is to experience it. Book a trial session for your child. No commitment. No pressure. Just building."

**Form fields:**
- Parent name (required)
- Child's first name (required)
- Child's age (required, dropdown: 8-18)
- Email (required)
- Phone number (required)
- "How did you hear about us?" (optional, dropdown: friend/referral, Instagram, Google, event, other)
- Preferred date for trial (optional, date picker showing available slots)

**Submit button:** "Apply for Trial Session" (electric blue, large)

**Below form:**
- "After applying, we will contact you within 24 hours to confirm your trial session."
- Trust elements: "No payment required for the trial." / "Limited spots available each month."

**Visual Direction:**
- Clean white background
- Form centered, maximum 500px wide
- Minimal styling, no clutter around the form
- Subtle dark navy border on form fields
- Loading state and success confirmation designed (not default browser)

---

## 2. PROGRAMS PAGE

### URL: /programs

**Hero:**
- Heading: "Every program is designed with intention."
- Subheading: "We do not teach random skills. Each program follows a structured path from curiosity to engineering competency."

### Program Detail Sections (one per program)

**Each program section includes:**

**Left column (40%):**
- Program name and level
- Age range
- Session format (duration, frequency)
- Group size (max 8 students per group)
- Price indication: "Starting from [price]/month" or "Contact us for pricing"
- CTA: "Apply Now"

**Right column (60%):**
- 3-4 sentence description of the program
- "What your child will learn" (5 bullet points)
- "What your child will build" (3 example projects)
- Skills developed (visual icons or tags)

**Example for Builders Program:**

> **Builders Program | Level 2**
> Ages 10-13 | Weekly, 2 hours | Max 8 students
>
> Your child moves beyond basics into real engineering integration. They combine sensors, motors, and code to build machines that perceive and respond to the world. Every project is more complex, every challenge more demanding.
>
> **What they will learn:**
> - Integrating multiple sensor types (ultrasonic, infrared, light)
> - Motor control and movement systems
> - Conditional programming logic
> - Basic CAD and 3D printing
> - Project documentation and presentation
>
> **Example projects:**
> - Obstacle-avoidance robot with dual sensors
> - Automated plant watering system with moisture detection
> - Line-following competition robot
>
> **Skills:** Electronics, Programming, Mechanical Design, Problem Solving, Communication

### Program Comparison Table

At the bottom of the page, a clear comparison table:

| Feature | Explorers | Builders | Engineers | Founders |
|---------|-----------|----------|-----------|----------|
| Age range | 8-10 | 10-13 | 13-16 | 15-18 |
| Session length | 2 hours | 2 hours | 2.5 hours | 2.5 hours |
| Group size | Max 8 | Max 8 | Max 6 | Max 6 |
| Projects per semester | 8-10 | 8-10 | 6-8 | 4-6 |
| Take-home projects | Yes | Yes | Yes | Yes |
| 3D printing | Introduced | Active | Advanced | Independent |
| Team projects | Occasional | Regular | Core | Core |
| Presentations | Guided | Independent | Advanced | Public |
| Founder Circle access | No | No | Eligible | Included |

**CTA at bottom:** "Not sure which program is right? Apply for a trial session and we will guide you."

---

## 3. ABOUT / STORY PAGE

### URL: /about

**Hero:**
- Heading: "Built by a maker. For future makers."
- Photo: Alex Bordei in the lab, working (not posed corporate headshot)

### Founder Story Section

**Content (narrative, first person from Alex):**
- Origin: Why Early Alpha was created
- Personal motivation: maker identity, children, vision for the future
- The gap in the market: what was missing in Bucharest for technical education
- The philosophy: intentional engineering education

**Format:** 4-5 short paragraphs, conversational but structured. Not corporate bio. Real voice.

**Example opening:**
> "I have always been the person who takes things apart to understand how they work. When I became a parent, I looked for a place where my children could learn the same way I did -- by building, breaking, and rebuilding. That place did not exist. So I built it."

### Mission and Values Section

**Mission:** "To transform curiosity into engineering skills through hands-on robotics, AI, and maker experiences."

**Values displayed as cards:**
1. Intentionality -- Every action has a reason.
2. Creation over consumption -- Children build, not scroll.
3. Focus -- Deep work beats distraction.
4. Curiosity with structure -- Exploration inside a system.
5. Long-term thinking -- We build future engineers, not short-term skills.

### The Lab Section

- Photos of the workshop space (4-6 images, gallery format)
- Brief description: "Our lab is designed like a modern engineering studio. Minimal, organized, equipped with professional-grade tools. Every surface, every tool, every detail is chosen with purpose."

### The Team Section

- Mentor profiles (photo, name, background, 2-sentence bio)
- Photo style: casual professional, in the lab, natural light
- No corporate headshots

**CTA:** "Come see the lab yourself. Book a trial session."

---

## 4. FAQ PAGE

### URL: /faq

Organized by parent concern category. Each question addresses a real objection or uncertainty.

### Category: Getting Started

**Q: What happens in a trial session?**
A: Your child joins a regular workshop session. They receive a welcome kit, a Mission Brief, and build a project alongside other students. At the end, we give you a brief summary of how it went. No sales pitch. No pressure.

**Q: Does my child need prior experience with robotics or coding?**
A: No. Our Explorers program starts from zero. We teach everything from the ground up. Many of our students had no technical background when they joined.

**Q: What age groups do you accept?**
A: We accept children aged 8-18. Students are grouped by skill level and age to ensure the right challenge for each child.

**Q: How do I enroll after the trial session?**
A: After the trial, we will discuss which program is the best fit. If you want to proceed, enrollment is completed online. You choose your preferred schedule and payment plan.

### Category: Program Details

**Q: How many students are in each group?**
A: Maximum 8 students per group for Explorers and Builders. Maximum 6 for Engineers and Founders. Small groups mean personalized attention.

**Q: How often are sessions held?**
A: Weekly. Each session is 2 to 2.5 hours depending on the program. We offer multiple schedule options (weekday evenings and weekends).

**Q: Do children take their projects home?**
A: Yes. Many projects are designed to be taken home. Larger or ongoing projects are stored in the lab and available for pickup when complete.

**Q: What tools and materials do you use?**
A: Arduino, Raspberry Pi, professional-grade sensors and motors, 3D printers, soldering equipment, CAD software, and more. All materials are included in the tuition. You do not need to buy anything separately.

### Category: Parent Concerns

**Q: Is it safe? My child will be using tools and electronics.**
A: Safety is foundational. We teach proper tool use from the first session. All electrical work is low-voltage. Soldering stations have safety features. Mentors are trained in workshop safety. The lab meets all safety standards.

**Q: My child has a short attention span. Will they stay engaged?**
A: Our session structure is designed for sustained focus. The combination of clear objectives, hands-on building, and tangible results keeps children engaged in ways that passive learning cannot. We regularly see children who struggle to focus in school thrive in our environment.

**Q: How is this different from coding classes or LEGO robotics?**
A: Coding classes teach programming in isolation. LEGO robotics uses pre-built kits with limited real engineering. Early Alpha teaches full-stack engineering: electronics, programming, mechanical design, and problem-solving with professional-grade tools. Our students build from components, not kits.

**Q: What if my child does not like it?**
A: That is what the trial session is for. There is no commitment. If it is not the right fit, there is no obligation. We want students who genuinely want to be here.

**Q: How do I track my child's progress?**
A: You receive weekly updates, monthly Growth Reports with detailed skills assessments, and quarterly progress calls with your child's mentor. You also have access to your child's profile on our platform.

### Category: Pricing and Logistics

**Q: How much does it cost?**
A: Pricing depends on the program and payment plan (monthly or semester). Contact us or apply for a trial to receive detailed pricing. Early Alpha is a premium program and priced accordingly.

**Q: Is there a sibling discount?**
A: Yes. Families with two or more enrolled children receive a discount. Contact us for details.

**Q: What is your cancellation policy?**
A: Monthly plans can be cancelled with 30 days notice. Semester plans are non-refundable but transferable to another child. Individual session absences can be made up within the same month, subject to availability.

**Q: Where are you located?**
A: We are located in [specific area], Bucharest. Full address and directions are provided upon enrollment. The lab is accessible by car and public transport.

---

## 5. BLOG / RESOURCES SECTION

### URL: /blog

**Purpose:** SEO content engine, parent education, authority building.

### Content Categories

**Category 1: Parent Insights**
Articles addressing parent concerns and education philosophy.
- "Why Your Child Needs Engineering Skills (Not Just Coding)"
- "Screen Time vs. Build Time: A Framework for Modern Parents"
- "What Intentional Education Actually Means"
- "How to Recognize (and Nurture) a Maker Mindset in Your Child"

**Category 2: Behind the Build**
Project breakdowns and workshop stories.
- "How Our Students Built an Autonomous Greenhouse Monitor"
- "From Idea to Prototype: A 12-Year-Old's First 3D-Printed Design"
- "What Happens in an Early Alpha Workshop Session"

**Category 3: Technology and Future**
Trends in technology, AI, and education.
- "What AI Means for Your Child's Future Career"
- "The Skills That Will Matter in 2035"
- "Why Romania Is Becoming a Robotics Education Hub"

**Category 4: Maker Culture**
Broader content about the maker movement and engineering.
- "5 Engineering Projects You Can Start at Home"
- "The History of the Maker Movement (And Why It Matters Now)"
- "Books Every Young Engineer Should Read"

### Blog Post Format
- 800-1500 words
- Clear heading and subheadings
- 1-2 relevant images (brand photography or clean diagrams)
- Author byline (Alex Bordei or named mentor)
- Related posts suggested at bottom
- CTA at end of every post: "Want your child to experience this? Book a trial session."
- Social sharing buttons (minimal: Facebook, LinkedIn, WhatsApp)

### Publishing Cadence
- 2 posts per month minimum
- 1 Parent Insights + 1 Behind the Build (alternating with other categories)
- Posts shared on Instagram (carousel summary), Telegram group, and email newsletter

---

## 6. SEO STRATEGY

### Primary Keywords (Romanian)

| Keyword | Search Intent | Target Page |
|---------|--------------|-------------|
| cursuri robotica copii bucuresti | Discovery | Home, Programs |
| ateliere robotica copii | Discovery | Programs |
| cursuri stem copii bucuresti | Discovery | Home |
| cursuri programare copii | Discovery | Programs |
| robotica pentru copii | Informational | Blog |
| educatie stem bucuresti | Informational | Blog, About |
| arduino copii curs | Specific | Programs |
| cursuri inginerie copii | Discovery | Programs |

### Secondary Keywords (Romanian)

| Keyword | Target Page |
|---------|-------------|
| activitati extracurriculare copii bucuresti | Home |
| cursuri weekend copii bucuresti | Programs |
| 3d printing copii | Blog, Programs |
| inteligenta artificiala copii | Blog |
| cadou experienta copii bucuresti | Home (seasonal) |

### English Keywords (for expat parents in Bucharest)

| Keyword | Target Page |
|---------|-------------|
| robotics workshops kids bucharest | Home |
| stem education bucharest | Home |
| engineering classes children bucharest | Programs |
| maker space kids bucharest | Home, About |

### On-Page SEO Requirements

**Every page must have:**
- Unique title tag (under 60 characters)
- Meta description (under 155 characters, includes CTA)
- H1 tag (one per page, includes primary keyword)
- H2 tags for major sections
- Alt text on all images (descriptive, keyword-natural)
- Internal links to at least 2 other pages
- Schema markup: LocalBusiness, EducationalOrganization, Course

**Home page title tag:**
"Early Alpha Engineering | Ateliere Robotica si AI pentru Copii | Bucuresti"

**Home page meta description:**
"Ateliere de robotica, AI si inginerie pentru copii 8-18 ani in Bucuresti. Educatie intentionala. Construieste viitorul. Aplica pentru o sesiune de proba."

### Technical SEO

- Mobile-first responsive design
- Page load speed under 2.5 seconds (Core Web Vitals compliant)
- SSL certificate (HTTPS)
- XML sitemap submitted to Google Search Console
- robots.txt configured
- Canonical URLs set
- Hreflang tags for Romanian/English versions (if bilingual)
- Google Business Profile fully optimized with photos, hours, description
- Local citations: Google Maps, Waze, local directories

### Content SEO Plan

**Month 1-3:** Publish 6 blog posts targeting primary Romanian keywords
**Month 4-6:** Add English content for expat audience
**Month 7-12:** Expand into long-tail keywords and video content (YouTube embeds with transcripts)

**Link building:**
- Guest posts on Romanian parenting blogs
- Features in local Bucharest press (tie to events/Maker Nights)
- Partnerships with tech companies (Arduino Romania, local makerspaces)
- University and school website mentions

---

## 7. CONVERSION OPTIMIZATION ELEMENTS

### Trust Signals (placed throughout the site)

**Above the fold on Home:**
- Number of students enrolled
- Parent satisfaction percentage
- "Featured in [press/media]" logos (when available)

**On Programs page:**
- Group size limits ("Max 8 students per group")
- Mentor credentials
- Materials included statement

**On Apply form:**
- "No payment required for trial"
- "We respond within 24 hours"
- Privacy statement: "We do not share your information."

### Urgency and Scarcity (honest, not manufactured)

- "Limited spots available for [upcoming semester]" (only when true)
- "Next trial sessions: [specific dates]" (creates time anchor)
- "Groups fill on a first-come, first-served basis" (true due to small group sizes)

### Exit Intent and Engagement

**Exit-intent popup (desktop only, triggers once per session):**
- "Before you go -- download our free guide: 'What Your Child Should Know About Technology Before Age 12'"
- Email capture form
- Clean design, brand-consistent, easy to close

**Sticky CTA bar (mobile):**
- Fixed bottom bar: "Book a Trial Session" with phone icon and form link
- Appears after 30 seconds on page or 50% scroll depth
- Dismissible

### Page-Level CTAs

| Page | Primary CTA | Secondary CTA |
|------|------------|---------------|
| Home | Apply for Trial Session | Watch Our Story |
| Programs | Apply Now | Download Program Guide (PDF) |
| About | Book a Trial | Join Our Community |
| Blog | Book a Trial (end of post) | Subscribe to Newsletter |
| FAQ | Still have questions? Contact Us | Apply for Trial |

### Analytics and Tracking

**Required tracking setup:**
- Google Analytics 4 with enhanced measurement
- Google Tag Manager for event tracking
- Facebook/Meta Pixel for retargeting
- Conversion events defined:
  - Trial form submission (primary conversion)
  - PDF download (secondary conversion)
  - Email signup (micro conversion)
  - Phone click (micro conversion)
  - Program page view > 30 seconds (engagement)
- Heatmap tool (Hotjar or Microsoft Clarity) on Home and Programs pages
- Monthly analytics review: traffic sources, conversion rates, page performance

---

## 8. TECHNICAL SPECIFICATIONS

### Platform Recommendation

**Primary: Custom build on Next.js or Webflow**

Rationale:
- Next.js: best performance, full control, ideal if developer resources available
- Webflow: excellent design control, CMS built-in, no developer dependency for content updates
- Both support the minimal, fast, branded experience required

**Not recommended:** WordPress (too generic, plugin bloat), Wix/Squarespace (limited customization for premium feel)

### Design Specifications

- Max content width: 1200px
- Typography: Space Grotesk (headings), Inter (body), JetBrains Mono (code/technical elements)
- Colors: as defined in brand system (Deep Navy #0D1B2A, Graphite #1B263B, Electric Blue #1F7AFF, Warm Orange #FF7A18)
- Border radius: 4px (subtle, not rounded)
- Shadows: minimal, soft (0 2px 8px rgba(0,0,0,0.08))
- Animations: subtle, purposeful (fade-in on scroll, hover states). No flashy transitions.
- Image format: WebP with JPEG fallback
- Favicon: Early Alpha logomark, sized for all platforms

### Page Structure (Sitemap)

```
/                       Home
/programs               Programs overview
/programs/explorers     Explorers detail (optional, can be sections on /programs)
/programs/builders      Builders detail
/programs/engineers     Engineers detail
/programs/founders      Founders detail
/about                  About / Story
/faq                    FAQ
/blog                   Blog listing
/blog/[slug]            Individual blog post
/apply                  Trial application form (can also be section on Home)
/contact                Contact information and map
/privacy                Privacy policy
/terms                  Terms and conditions
```

### Performance Targets

| Metric | Target |
|--------|--------|
| Largest Contentful Paint | Under 2.5s |
| First Input Delay | Under 100ms |
| Cumulative Layout Shift | Under 0.1 |
| Time to Interactive | Under 3.5s |
| Mobile PageSpeed score | 90+ |
| Desktop PageSpeed score | 95+ |

---

*Document: 18-Website-Structure.md*
*Brand: Early Alpha Engineering*
*Status: Production Ready*
