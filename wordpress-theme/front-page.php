<?php
/**
 * Front page template for the DCG Landing theme.
 *
 * @package DCG
 */

get_header();
$img     = get_template_directory_uri() . '/assets/img';
$logo    = $img . '/dcg-logo.png';
$hero_bg = get_template_directory_uri() . '/assets/video/hero-bg.mp4';
$tel     = dcg_info( 'tel' );
$phone   = dcg_info( 'phone' );
?>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
<div class="cursor" id="cursor" aria-hidden="true"></div>
<div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
	<defs>
		<g id="i-balance"><path d="M12 3v18M6 21h12M12 6l-7 2 3.5 6a3.5 3.5 0 0 1-7 0M12 6l7 2-3.5 6a3.5 3.5 0 0 0 7 0" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></g>
		<g id="i-tag"><path d="M3 12V5a2 2 0 0 1 2-2h7l9 9-9 9-9-9z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><circle cx="7.5" cy="7.5" r="1.5" fill="currentColor"/></g>
		<g id="i-shield"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M9 12l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></g>
		<g id="i-clock"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></g>
		<g id="i-globe"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18" fill="none" stroke="currentColor" stroke-width="1.75"/></g>
		<g id="i-lock"><rect x="5" y="11" width="14" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M8 11V8a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="1.75"/></g>
		<g id="i-cloud"><path d="M7 18a4 4 0 0 1-.5-8 6 6 0 0 1 11.5 1.5A3.5 3.5 0 0 1 17 18H7z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/></g>
		<g id="i-mail"><rect x="3" y="5" width="18" height="14" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.75"/><path d="M4 7l8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></g>
		<g id="i-phone"><path d="M6 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L21 12l2 5v3a2 2 0 0 1-2 2A16 16 0 0 1 4 5a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" transform="translate(-1)"/></g>
		<g id="i-chat"><path d="M4 5h16v11H9l-5 4V5z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M8 9h8M8 12h5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></g>
		<g id="i-arrow"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></g>
		<g id="i-updiag"><path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></g>
	</defs>
</svg>

<header class="site-header" id="siteHeader">
	<div class="wrap header-inner">
		<a href="#top" class="brand" data-cursor="grow" aria-label="<?php echo esc_attr( dcg_info( 'name' ) ); ?> home">
			<img src="<?php echo esc_url( $logo ); ?>" alt="DCG seal">
			<span class="name">Dioguardi<small>Consultation Group</small></span>
		</a>
		<nav class="nav" id="mainNav" aria-label="Primary">
			<a href="#approach">Approach</a>
			<a href="#services">Services</a>
			<a href="#results">Results</a>
			<a href="#clients">Clients</a>
			<a href="#team">Team</a>
			<a href="#faq">Questions</a>
		</nav>
		<div class="header-cta">
			<a href="tel:<?php echo esc_attr( $tel ); ?>" class="header-phone"><small>Speak with us</small><?php echo esc_html( $phone ); ?></a>
			<a href="#contact" class="btn" data-magnetic data-cursor="grow">Book a consultation <svg><use href="#i-updiag"/></svg></a>
			<button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav"><span></span><span></span><span></span></button>
		</div>
	</div>
</header>

<!-- Hero -->
<section class="hero" id="top">
  <video class="hero-video" autoplay muted loop playsinline poster="<?php echo esc_url( $logo ); ?>">
    <source src="<?php echo esc_url( $hero_bg ); ?>" type="video/mp4">
  </video>
  <div class="hero-scrim" aria-hidden="true"></div>
  <div class="hero-grain" aria-hidden="true"></div>
  <div class="wrap">
    <div class="hero-grid">
      <div class="hero-copy">
        <span class="eyebrow"><span class="idx">Est. 2000</span> Independent IT advisory</span>
        <h1>The IT partner that answers <em>to you,</em> not a vendor.</h1>
        <p class="lead">We are independent by design. No products to push, no quotas to hit. Just the setup that actually fits your business, run by the people who built it.</p>
        <div class="hero-actions">
          <a href="#contact" class="btn solid-light" data-magnetic data-cursor="grow">Book a consultation <svg><use href="#i-updiag"/></svg></a>
          <a href="#services" class="btn on-dark" data-cursor="grow">What we handle</a>
        </div>
      </div>
      <div class="hero-side">
        <div class="hero-stat"><div class="n" data-count="25">0<span>+</span></div><div class="l">Years advising small business</div></div>
        <div class="hero-stat"><div class="n" data-count="100">0<span>%</span></div><div class="l">Independent, no vendor ties</div></div>
        <div class="hero-stat"><div class="n">1</div><div class="l">Number you call for all of it</div></div>
      </div>
    </div>
  </div>
  <div class="hero-scroll" aria-hidden="true"><span class="rail"></span>Scroll</div>
</section>

<!-- Brand marquee -->
<div class="brands" aria-label="Platforms we work across">
  <div class="marquee" id="marquee">
    <span class="item">Microsoft 365</span><span class="item">Google Workspace</span><span class="item">Microsoft Exchange</span><span class="item">VoIP Telephony</span><span class="item">Cloud Infrastructure</span><span class="item">Managed Backup</span>
    <span class="item">Microsoft 365</span><span class="item">Google Workspace</span><span class="item">Microsoft Exchange</span><span class="item">VoIP Telephony</span><span class="item">Cloud Infrastructure</span><span class="item">Managed Backup</span>
  </div>
</div>

<!-- Approach (real sequence, numbered) -->
<section class="section approach" id="approach">
  <div class="wrap">
    <div class="approach-head">
      <div class="lead-in reveal">
        <span class="eyebrow"><span class="idx">01</span> How we work</span>
        <h2 style="margin-top:16px">Advice first. Everything else follows.</h2>
      </div>
      <p class="reveal" data-d="1" style="max-width:34ch">Twenty-five years has taught us that most IT problems start as bad advice. So we lead with the conversation, not the invoice.</p>
    </div>
    <div class="approach-list">
      <div class="step reveal">
        <button class="step-toggle" aria-expanded="false">
          <div class="num">01</div>
          <div class="body"><h3>We listen before we recommend</h3><p>A short, honest conversation about how you actually work and where things break down. No sales script.</p></div>
          <div class="meta">Discovery <span class="step-plus"></span></div>
        </button>
        <div class="step-detail"><div class="step-detail-inner">
          <p>Most firms open with a product. We open with questions. Before anything gets quoted, we want to understand what your day looks like, what already works, and what quietly costs you time.</p>
          <ul class="step-phases">
            <li><span class="ph">First week</span> A working session to walk your setup, list what breaks, and rank it by what actually hurts the business.</li>
            <li><span class="ph">First month</span> A short written summary of what we found, in plain language, so you can make a decision without a translator.</li>
            <li><span class="ph">Ongoing</span> We revisit the picture as your business changes, so the plan never goes stale.</li>
          </ul>
        </div></div>
      </div>
      <div class="step reveal">
        <button class="step-toggle" aria-expanded="false">
          <div class="num">02</div>
          <div class="body"><h3>We map the real problem</h3><p>You get a plain read on what to fix first, what can wait, and what it will cost, before any work begins.</p></div>
          <div class="meta">Assessment <span class="step-plus"></span></div>
        </button>
        <div class="step-detail"><div class="step-detail-inner">
          <p>The goal here is no surprises. You see the scope, the sequence, and the number before we touch a thing, and you decide what moves forward.</p>
          <ul class="step-phases">
            <li><span class="ph">First week</span> A prioritized fix list with a clear cost against each item, not a lump-sum estimate.</li>
            <li><span class="ph">First month</span> Agreement on what we tackle now and what waits, so spending tracks the business, not the invoice.</li>
            <li><span class="ph">Ongoing</span> Quarterly check-ins to catch small issues before they grow into emergencies.</li>
          </ul>
        </div></div>
      </div>
      <div class="step reveal">
        <button class="step-toggle" aria-expanded="false">
          <div class="num">03</div>
          <div class="body"><h3>We build it the right way once</h3><p>Installation, migration, and setup done properly, so you are not paying twice to redo it later.</p></div>
          <div class="meta">Implementation <span class="step-plus"></span></div>
        </button>
        <div class="step-detail"><div class="step-detail-inner">
          <p>Rushed installs are why so many small businesses call someone new every two years. We do it once, document it, and leave you with a setup you can actually understand.</p>
          <ul class="step-phases">
            <li><span class="ph">First week</span> The critical piece gets stood up first, tested against real use, not just a checklist.</li>
            <li><span class="ph">First month</span> Migrations and rollouts scheduled around your hours, so nothing important goes down mid-day.</li>
            <li><span class="ph">Ongoing</span> Plain documentation of what was built and why, handed to you, not held hostage.</li>
          </ul>
        </div></div>
      </div>
      <div class="step reveal">
        <button class="step-toggle" aria-expanded="false">
          <div class="num">04</div>
          <div class="body"><h3>We stay on the line</h3><p>Day-to-day support and disaster recovery from the same people, so nothing gets lost in a handoff.</p></div>
          <div class="meta">Ongoing <span class="step-plus"></span></div>
        </button>
        <div class="step-detail"><div class="step-detail-inner">
          <p>The relationship does not end at go-live. The person who built your setup is the person who answers when it needs attention, so there is never a cold handoff during a crisis.</p>
          <ul class="step-phases">
            <li><span class="ph">First week</span> A direct line to reach us, with no phone tree and no ticket queue between you and a fix.</li>
            <li><span class="ph">First month</span> Backups and recovery tested for real, so you know they work before you ever need them.</li>
            <li><span class="ph">Ongoing</span> Steady monitoring and a standing invitation to call about anything, big or small.</li>
          </ul>
        </div></div>
      </div>
    </div>
  </div>
</section>

<!-- Services (asymmetric, SVG icons, numbered) -->
<section class="section" id="services">
  <div class="wrap">
    <div class="lead-in reveal" style="margin-bottom:52px">
      <span class="eyebrow"><span class="idx">02</span> What we handle</span>
      <h2 style="margin-top:16px">The full stack a small business runs on</h2>
      <p style="margin-top:16px">Pick the thing slowing you down. We take it from there, and we own it end to end.</p>
    </div>
    <div class="svc-grid">
      <article class="svc reveal" data-cursor="grow"><span class="no">01</span><div class="ic"><svg><use href="#i-globe"/></svg></div><h3>Website &amp; email hosting</h3><p>Reliable hosting for your site and mail so customers and colleagues can always reach you, with none of the downtime you have learned to expect.</p></article>
      <article class="svc reveal" data-d="1" data-cursor="grow"><span class="no">02</span><div class="ic"><svg><use href="#i-lock"/></svg></div><h3>Data protection &amp; recovery</h3><p>Layered backups and a tested recovery plan, so a ransomware note or a dead drive is an inconvenience, not the end of your business.</p></article>
      <article class="svc reveal" data-cursor="grow"><span class="no">03</span><div class="ic"><svg><use href="#i-cloud"/></svg></div><h3>Managed &amp; cloud</h3><p>Cloud infrastructure and managed services sized to what you need now, with room to grow, minus the guesswork.</p></article>
      <article class="svc reveal" data-d="1" data-cursor="grow"><span class="no">04</span><div class="ic"><svg><use href="#i-mail"/></svg></div><h3>Email solutions</h3><p>Exchange, Google Workspace, and Microsoft 365 set up, migrated, and kept quietly running in the background.</p></article>
      <article class="svc reveal" data-d="2" data-cursor="grow"><span class="no">05</span><div class="ic"><svg><use href="#i-phone"/></svg></div><h3>VoIP phone systems</h3><p>Business phone service that follows your team to the office, the job site, or the kitchen table without missing a call.</p></article>
      <article class="svc reveal" data-d="3" data-cursor="grow"><span class="no">06</span><div class="ic"><svg><use href="#i-chat"/></svg></div><h3>Support &amp; troubleshooting</h3><p>When something breaks you reach a person who knows your setup and fixes it, not a queue and a ticket number.</p></article>
    </div>
  </div>
</section>

<!-- About / manifesto (parallax video) -->
<section class="section about" id="about">
  <div class="wrap">
    <div class="about-grid">
      <div class="about-media reveal">
        <div class="seal-motif" aria-hidden="true">
          <span class="ring"></span><span class="ring"></span><span class="ring"></span>
          <span class="mono">DCG</span>
        </div>
        <div class="tag"><div class="y">2000</div><div class="t">Established, still here</div></div>
      </div>
      <div class="about-copy reveal" data-d="1">
        <span class="eyebrow" style="color:var(--sky-soft)"><span class="idx" style="color:var(--sky)">03</span> Who we are</span>
        <!-- idx sequence: 01 approach, 02 services, 03 about, 04 numbers, 05 why, 06 compare, 07 clients, 08 team, 09 faq, 10 contact -->
        <p class="about-quote" style="margin-top:20px">"Independence is not a marketing line for us. It is the reason clients stay for two decades."</p>
        <p>Dioguardi Consultation Group opened in 2000 on a simple bet: local businesses deserve expert technology help without being sold to. We take no vendor commissions and carry no product quotas, so the recommendation you get is the one that serves you.</p>
        <p>That is also why our clients tend to stay. When the person who set up your systems is the same person who picks up when they break, trust compounds year over year.</p>
        <div class="stats-row">
          <div class="stat"><div class="n" data-count="25">0<span>+</span></div><p>Years in continuous practice</p></div>
          <div class="stat"><div class="n" data-count="100">0<span>%</span></div><p>Vendor-neutral, always</p></div>
          <div class="stat"><div class="n">NY</div><p>Rooted in Syosset, Long Island</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- By the Numbers (animated count-ups) -->
<section class="section metrics" id="results">
  <div class="wrap">
    <div class="lead-in reveal" style="margin-bottom:52px">
      <span class="eyebrow" style="color:var(--sky-soft)"><span class="idx" style="color:var(--sky)">04</span> By the numbers</span>
      <h2 style="margin-top:16px;color:#fff">What two decades of showing up looks like</h2>
      <p style="margin-top:16px;color:rgba(255,255,255,.72)">The figures below are representative placeholders for review. Swap in your live numbers and the section reads the same.</p>
    </div>
    <div class="metric-grid">
      <div class="metric reveal"><div class="m-num"><span data-count="25" data-suffix="+">0</span></div><h3>Years in practice</h3><p>Independent and operating since 2000, through every shift the industry has thrown at small business.</p></div>
      <div class="metric reveal" data-d="1"><div class="m-num"><span data-count="480" data-suffix="+">0</span></div><h3>Businesses served</h3><p>Local shops, offices, and practices across Long Island and the tri-state area that run on systems we built.</p></div>
      <div class="metric reveal" data-d="2"><div class="m-num"><span data-count="96" data-suffix="%">0</span></div><h3>Client retention</h3><p>Most clients who start with us stay with us. The relationship is the product, not a one-time install.</p></div>
      <div class="metric reveal"><div class="m-num"><span data-count="1" data-prefix="&lt; " data-suffix=" hr">0</span></div><h3>Average response</h3><p>When something breaks, you hear back fast, from someone who already knows your setup.</p></div>
      <div class="metric reveal" data-d="1"><div class="m-num"><span data-count="99.9" data-decimals="1" data-suffix="%">0</span></div><h3>Uptime we design for</h3><p>Backups, monitoring, and recovery planned so the lights stay on and the doors stay open.</p></div>
      <div class="metric reveal" data-d="2"><div class="m-num"><span data-count="0" data-prefix="$" data-suffix="">0</span></div><h3>Vendor commissions taken</h3><p>Zero, by design. Nothing we recommend is tied to a kickback, so the advice is only ever about you.</p></div>
    </div>
  </div>
</section>

<!-- Reasons (offset grid, not 4-up) -->
<section class="section reasons">
  <div class="wrap">
    <div class="lead-in reveal" style="margin-bottom:48px">
      <span class="eyebrow"><span class="idx">05</span> Why DCG</span>
      <h2 style="margin-top:16px">An advisor, not a reseller</h2>
    </div>
    <div class="reasons-grid">
      <div class="reason reveal" data-cursor="grow"><div class="ic"><svg><use href="#i-balance"/></svg></div><div><h3>Unbiased by design</h3><p>Because we sell no products, our only incentive is to recommend what genuinely fits. You get the honest answer, even when it means doing less.</p></div></div>
      <div class="reason reveal" data-d="1" data-cursor="grow"><div class="ic"><svg><use href="#i-tag"/></svg></div><div><h3>Priced to make sense</h3><p>Competitive rates with no padding. You see the cost before we start, and the number you approve is the number you pay.</p></div></div>
      <div class="reason reveal" data-cursor="grow"><div class="ic"><svg><use href="#i-shield"/></svg></div><div><h3>Setup through recovery</h3><p>Installation, daily support, troubleshooting, and disaster recovery under one roof, so nothing falls between two vendors.</p></div></div>
      <div class="reason reveal" data-d="1" data-cursor="grow"><div class="ic"><svg><use href="#i-clock"/></svg></div><div><h3>Here for the long run</h3><p>We have kept the lights on since 2000. The relationship you start today is with a firm that plans to answer the phone in another decade.</p></div></div>
    </div>
  </div>
</section>

<!-- How We Compare (interactive toggle table) -->
<section class="section compare" id="compare">
  <div class="wrap">
    <div class="compare-head">
      <div class="lead-in reveal">
        <span class="eyebrow"><span class="idx">06</span> How we compare</span>
        <h2 style="margin-top:16px">The difference is who we answer to</h2>
        <p style="margin-top:16px">Most IT companies resell a vendor's products and earn on what they sell you. We do not. Toggle a column to see how that changes the day-to-day.</p>
      </div>
      <div class="compare-toggle reveal" data-d="1" role="tablist" aria-label="Compare providers">
        <button class="ct-btn active" role="tab" aria-selected="true" data-col="dcg">DCG</button>
        <button class="ct-btn" role="tab" aria-selected="false" data-col="msp">Typical vendor-tied IT</button>
        <span class="ct-thumb" aria-hidden="true"></span>
      </div>
    </div>
    <div class="compare-table reveal" data-d="1" data-active="dcg">
      <div class="ct-row ct-labels" aria-hidden="true">
        <div class="ct-cell ct-feature"></div>
        <div class="ct-cell ct-dcg">DCG</div>
        <div class="ct-cell ct-msp">Typical vendor-tied IT</div>
      </div>
      <div class="ct-row reveal">
        <div class="ct-cell ct-feature">Whose interest comes first</div>
        <div class="ct-cell ct-dcg"><span class="ct-mark yes"></span>Yours. We sell no products, so advice is the whole job.</div>
        <div class="ct-cell ct-msp"><span class="ct-mark no"></span>The vendor's. Recommendations follow what they resell.</div>
      </div>
      <div class="ct-row reveal">
        <div class="ct-cell ct-feature">Pricing transparency</div>
        <div class="ct-cell ct-dcg"><span class="ct-mark yes"></span>Cost agreed up front. The number you approve is what you pay.</div>
        <div class="ct-cell ct-msp"><span class="ct-mark no"></span>Bundled licensing and markups that are hard to unpick.</div>
      </div>
      <div class="ct-row reveal">
        <div class="ct-cell ct-feature">Who answers when it breaks</div>
        <div class="ct-cell ct-dcg"><span class="ct-mark yes"></span>The person who built your setup, on a direct line.</div>
        <div class="ct-cell ct-msp"><span class="ct-mark no"></span>A ticket queue and a tier-one script.</div>
      </div>
      <div class="ct-row reveal">
        <div class="ct-cell ct-feature">Contract shape</div>
        <div class="ct-cell ct-dcg"><span class="ct-mark yes"></span>Work scoped to what you need, with room to stop.</div>
        <div class="ct-cell ct-msp"><span class="ct-mark no"></span>Long lock-ins sized to the seat count, not the need.</div>
      </div>
      <div class="ct-row reveal">
        <div class="ct-cell ct-feature">What happens to what already works</div>
        <div class="ct-cell ct-dcg"><span class="ct-mark yes"></span>We keep it if it serves you. Change has to earn its place.</div>
        <div class="ct-cell ct-msp"><span class="ct-mark no"></span>Rip-and-replace, because replacement is the revenue.</div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials (drag/scroll carousel) -->
<section class="section testimonials" id="clients">
  <div class="wrap">
    <div class="tst-head">
      <div class="lead-in reveal">
        <span class="eyebrow" style="color:var(--sky-soft)"><span class="idx" style="color:var(--sky)">07</span> Client trust</span>
        <h2 style="margin-top:16px;color:#fff">The people who stayed</h2>
        <p style="margin-top:16px;color:rgba(255,255,255,.72)">Placeholder quotes for review, written to sound like the clients a firm like this actually keeps. Swap in real names and words when you have them.</p>
      </div>
      <div class="tst-nav reveal" data-d="1">
        <button class="tst-arrow" data-dir="prev" aria-label="Previous testimonial"><svg style="transform:rotate(180deg)"><use href="#i-arrow"/></svg></button>
        <button class="tst-arrow" data-dir="next" aria-label="Next testimonial"><svg><use href="#i-arrow"/></svg></button>
      </div>
    </div>
  </div>
  <div class="tst-track-wrap reveal" data-d="1">
    <div class="tst-track" id="tstTrack">
      <figure class="tst-card">
        <div class="tst-quote-mark" aria-hidden="true">&#8220;</div>
        <blockquote>When our point-of-sale went down on a Saturday, they had us taking cards again in under an hour. The last company would have opened a ticket and called Monday.</blockquote>
        <figcaption>
          <span class="tst-avatar" aria-hidden="true">RM</span>
          <span class="tst-meta"><span class="tst-name">R. Marano</span><span class="tst-role">Owner, neighborhood retail shop</span></span>
        </figcaption>
      </figure>
      <figure class="tst-card">
        <div class="tst-quote-mark" aria-hidden="true">&#8220;</div>
        <blockquote>They moved our patient records to a compliant setup without a single day of downtime. Front desk barely noticed, which is exactly what I wanted.</blockquote>
        <figcaption>
          <span class="tst-avatar" aria-hidden="true">DP</span>
          <span class="tst-meta"><span class="tst-name">Dr. A. Patel</span><span class="tst-role">Practice manager, medical office</span></span>
        </figcaption>
      </figure>
      <figure class="tst-card">
        <div class="tst-quote-mark" aria-hidden="true">&#8220;</div>
        <blockquote>What sold me was being told I did not need half of what another vendor quoted. Ten years later I still call the same person, and he still picks up.</blockquote>
        <figcaption>
          <span class="tst-avatar" aria-hidden="true">SB</span>
          <span class="tst-meta"><span class="tst-name">S. Brennan</span><span class="tst-role">Partner, small law firm</span></span>
        </figcaption>
      </figure>
      <figure class="tst-card">
        <div class="tst-quote-mark" aria-hidden="true">&#8220;</div>
        <blockquote>I run crews from a truck, not a desk. They set up phones and email that just work from the field, and they explain things without making me feel dumb.</blockquote>
        <figcaption>
          <span class="tst-avatar" aria-hidden="true">TK</span>
          <span class="tst-meta"><span class="tst-name">T. Kowalski</span><span class="tst-role">Owner, contracting business</span></span>
        </figcaption>
      </figure>
    </div>
  </div>
  <div class="wrap"><div class="tst-dots" id="tstDots" role="tablist" aria-label="Choose testimonial"></div></div>
</section>

<!-- Team / Leadership (placeholder profiles, hover reveal) -->
<section class="section team" id="team">
  <div class="wrap">
    <div class="lead-in reveal" style="margin-bottom:52px">
      <span class="eyebrow"><span class="idx">08</span> The people</span>
      <h2 style="margin-top:16px">You will know who you are calling</h2>
      <p style="margin-top:16px">Names and bios below are placeholders for review. The point they make is real: at DCG you work with the same small team, not a rotating cast of technicians.</p>
    </div>
    <div class="team-grid">
      <article class="team-card reveal" data-cursor="grow">
        <div class="team-photo" aria-hidden="true"><span class="team-mono">JD</span></div>
        <div class="team-info">
          <h3>J. Dioguardi</h3>
          <span class="team-role">Founder &amp; principal advisor</span>
          <p>Started the firm in 2000 and still takes the first call on most engagements. Believes the right answer is usually the simplest one a client can run without him in the room.</p>
        </div>
      </article>
      <article class="team-card reveal" data-d="1" data-cursor="grow">
        <div class="team-photo" aria-hidden="true"><span class="team-mono">MR</span></div>
        <div class="team-info">
          <h3>M. Rivera</h3>
          <span class="team-role">Systems &amp; infrastructure lead</span>
          <p>Handles the builds and migrations, the quiet work that clients only notice when it is done badly somewhere else. Documents everything so nothing lives in one person's head.</p>
        </div>
      </article>
      <article class="team-card reveal" data-d="2" data-cursor="grow">
        <div class="team-photo" aria-hidden="true"><span class="team-mono">CL</span></div>
        <div class="team-info">
          <h3>C. Lang</h3>
          <span class="team-role">Client support &amp; recovery</span>
          <p>The voice on the other end when something breaks. Treats a down system like the emergency it is for the owner, and explains the fix in words a non-technical client can follow.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section faq" id="faq">
  <div class="wrap">
    <div class="faq-grid">
      <div class="reveal">
        <span class="eyebrow"><span class="idx">09</span> Before you call</span>
        <h2 style="margin-top:16px">Straight answers</h2>
        <p style="margin-top:16px">The questions we hear most from business owners weighing a switch.</p>
      </div>
      <div class="faq-list reveal" data-d="1">
        <div class="faq-item"><button class="faq-q" aria-expanded="false">Do you lock us into specific vendors or products?<span class="pm"></span></button><div class="faq-a"><p>No. We are independent and take no commissions, so we recommend what fits your business. If your current setup is fine, we will tell you that too.</p></div></div>
        <div class="faq-item"><button class="faq-q" aria-expanded="false">We are a small shop. Are we too small to work with you?<span class="pm"></span></button><div class="faq-a"><p>Small businesses are who we built the firm for. Much of our work is with local companies that depend on their systems but have no in-house IT team.</p></div></div>
        <div class="faq-item"><button class="faq-q" aria-expanded="false">What happens when something breaks after hours?<span class="pm"></span></button><div class="faq-a"><p>You reach someone who already knows your environment. Recovery is handled by the same people who set the system up, so there is no learning curve mid-crisis.</p></div></div>
        <div class="faq-item"><button class="faq-q" aria-expanded="false">How do you charge?<span class="pm"></span></button><div class="faq-a"><p>We scope the work, give you the cost up front, and get your approval before starting. Ongoing support can be arranged as a plan or as needed.</p></div></div>
        <div class="faq-item"><button class="faq-q" aria-expanded="false">Can you work with the systems we already have?<span class="pm"></span></button><div class="faq-a"><p>Usually, yes. We work across Microsoft 365, Google Workspace, Exchange, and most common business platforms, and we would rather improve what works than replace it for the sake of it.</p></div></div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section cta" id="contact">
  <div class="cta-aurora" aria-hidden="true"></div>
  <div class="cta-grid-lines" aria-hidden="true"></div>
  <canvas class="cta-canvas" id="ctaCanvas" aria-hidden="true"></canvas>
  <div class="wrap">
    <span class="eyebrow" style="justify-content:center;color:var(--sky-soft)"><span class="idx" style="color:var(--sky)">10</span> Let us take a look</span>
    <h2>Tell us what is not working.</h2>
    <p>Book a consultation and we will give you a straight read on your setup: what to fix first, what can wait, and what it costs. No obligation, no pitch.</p>
    <div class="cta-actions">
      <a href="tel:<?php echo esc_attr( $tel ); ?>" class="btn solid-light" data-magnetic data-cursor="grow"><svg><use href="#i-phone"/></svg> Call <?php echo esc_html( $phone ); ?></a>
      <a href="<?php echo esc_url( dcg_info( 'contact' ) ); ?>" class="btn on-dark" data-cursor="grow">Send a message <svg><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a href="#top" class="brand"><img src="<?php echo esc_url( $logo ); ?>" alt="DCG seal"><span class="name">Dioguardi<small>Consultation Group</small></span></a>
        <p>Independent IT advisory for small businesses since 2000. Vendor-neutral advice, fair pricing, from setup through recovery.</p>
      </div>
      <div><h4>Explore</h4><ul><li><a href="#approach">Approach</a></li><li><a href="#results">Results</a></li><li><a href="#clients">Clients</a></li><li><a href="#team">Team</a></li><li><a href="#faq">Questions</a></li></ul></div>
      <div><h4>Services</h4><ul><li><a href="#services">Hosting &amp; email</a></li><li><a href="#services">Data protection</a></li><li><a href="#services">Managed &amp; cloud</a></li><li><a href="#services">VoIP &amp; support</a></li></ul></div>
      <div><h4>Contact</h4><address>338 Jericho Tpke #266<br>Syosset, NY 11791<br><br><a href="tel:<?php echo esc_attr( $tel ); ?>" class="tlink"><?php echo esc_html( $phone ); ?></a></address></div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <span id="yr"></span> Dioguardi Consultation Group, Inc.</span>
      <span>Syosset, New York</span>
    </div>
  </div>
</footer>

<?php get_footer(); ?>
