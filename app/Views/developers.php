<?= $this->include('includes/head') ?>
<?= $this->include('includes/nav') ?>

<main>
    <section class="hero hero-developers">
        <div class="container developer-hero-layout">
            <div>
                <p class="eyebrow">Developer information · 2025–2026</p>
                <h1>Built by three.<br><span>Driven by what’s next.</span></h1>
                <p class="hero-copy">Meet Benjie, Louise, and Mary Joy — three aspiring developers working toward a shared goal through curiosity, collaboration, and continuous learning.</p>
                <div class="hero-actions">
                    <a class="button button-light" href="#developers">Meet the team <span aria-hidden="true">↓</span></a>
                    <a class="button button-ghost" href="<?= base_url('contact') ?>">Get in touch</a>
                </div>
            </div>
            <div class="developer-hero-card">
                <span class="code-mark">&lt;/&gt;</span>
                <p>TEAM MANIFESTO</p>
                <blockquote>“Keep learning.<br>Keep building.<br>Build together.”</blockquote>
                <span class="manifesto-index">01 — 03 / ASPIRING DEVELOPERS</span>
            </div>
        </div>
    </section>

    <section class="section-block container" id="about-team">
        <div class="about-story">
            <div>
                <p class="eyebrow">01 / About our team</p>
                <h2>Technology is more meaningful when we make it together.</h2>
            </div>
            <div class="story-copy">
                <p>We are three aspiring developers brought together by an interest in technology and a shared goal: to keep learning and create useful work. We believe good ideas grow through collaboration, creative thinking, and the dedication to keep improving.</p>
                <p>This portfolio introduces our group and gives us a space to present our work, explore our skills, and celebrate progress along the way.</p>
            </div>
        </div>
    </section>

    <section class="developers-section" id="developers">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">02 / Meet the developers</p>
                <h2>Three people, many possibilities.</h2>
                <p>Get to know the people behind the portfolio: their interests, skills, and what each one brings to the team.</p>
            </div>
            <div class="developer-grid">
                <?php foreach ($members as $index => $member): ?>
                    <article class="developer-card" id="<?= esc(strtolower(str_replace(' ', '-', $member['name']))) ?>">
                        <div class="developer-card-top">
                            <div class="profile-placeholder profile-placeholder-large" role="img" aria-label="Profile photo of <?= esc($member['name']) ?>">
                                <?php if (! empty($member['photo'])): ?>
                                    <img src="<?= base_url($member['photo']) ?>" alt="<?= esc($member['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <span><?= esc($member['avatar']) ?></span>
                                    <small>ADD<br>PHOTO</small>
                                <?php endif; ?>
                            </div>
                            <span class="developer-number">0<?= esc((string) ($index + 1)) ?></span>
                        </div>
                        <p class="member-meta"><?= esc($member['designation']) ?></p>
                        <h3><?= esc($member['name']) ?></h3>
                        <p><?= esc($member['bio']) ?></p>
                        <div class="developer-detail">
                            <h4>Skills</h4>
                            <div class="skill-list">
                                <?php foreach ($member['skills'] as $skill): ?>
                                    <span><?= esc($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="developer-detail">
                            <h4>Interests</h4>
                            <p><?= esc($member['interests']) ?></p>
                        </div>
                        <div class="developer-detail">
                            <h4>Team contribution</h4>
                            <p><?= esc($member['contribution']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-block container" id="skills">
        <div class="section-heading">
            <p class="eyebrow">03 / Skills &amp; expertise</p>
            <h2>What we’re learning to build.</h2>
            <p>A snapshot of each member's experience across six development and project disciplines.</p>
        </div>
        <div class="expertise-grid">
            <?php foreach ($skillAreas as $skillArea): ?>
                <article class="expertise-card">
                    <span class="expertise-icon" aria-hidden="true"><?= esc($skillArea['icon']) ?></span>
                    <h3><?= esc($skillArea['title']) ?></h3>
                    <?php foreach ($skillArea['members'] as $memberName => $description): ?>
                        <p><strong><?= esc($memberName) ?>:</strong> <?= esc($description) ?></p>
                    <?php endforeach; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mission-section" id="mission">
        <div class="container mission-grid">
            <article class="mission-card">
                <p class="eyebrow">04 / Our vision</p>
                <h2>Become thoughtful developers who turn ideas into useful, human-centered digital experiences.</h2>
                <p>Our vision is to grow our knowledge and confidence so we can contribute to technology that helps people and communities.</p>
            </article>
            <article class="mission-card mission-card-accent">
                <p class="eyebrow">Our mission</p>
                <h2>Learn with purpose. Create with care.</h2>
                <p>We aim to strengthen our skills through practice, work collaboratively, approach challenges with curiosity, and keep improving the quality of what we build.</p>
            </article>
        </div>
    </section>

    <section class="section-block container" id="values">
        <div class="section-heading">
            <p class="eyebrow">05 / Our core values</p>
            <h2>The principles behind the process.</h2>
        </div>
        <div class="values-grid">
            <?php foreach ([
                ['01', 'Teamwork', 'Share ideas and make progress together.'],
                ['02', 'Creativity', 'Look for thoughtful, original ways forward.'],
                ['03', 'Innovation', 'Stay open to better approaches and new tools.'],
                ['04', 'Responsibility', 'Be intentional about our choices and commitments.'],
                ['05', 'Continuous learning', 'Treat every challenge as a chance to grow.'],
                ['06', 'Excellence', 'Take pride in careful, considered work.'],
            ] as [$number, $title, $description]): ?>
                <article class="value-card">
                    <span><?= esc($number) ?></span>
                    <h3><?= esc($title) ?></h3>
                    <p><?= esc($description) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="philosophy-section" id="philosophy">
        <div class="container philosophy-layout">
            <p class="eyebrow">06 / Development philosophy</p>
            <div>
                <h2>Start with the problem. Stay curious about the solution.</h2>
                <p>We approach challenges by listening, asking questions, and breaking problems into manageable steps. We share ideas, learn from mistakes, and refine our work together. Progress comes from being responsible with our work and open to continuous improvement.</p>
            </div>
        </div>
    </section>

    <section class="contact-cta" id="contact">
        <div class="container contact-cta-layout">
            <div>
                <p class="eyebrow">07 / Contact the team</p>
                <h2>Have an idea to share?</h2>
                <p>Questions, feedback, or ideas? Send us a message through the contact form or reach us by email.</p>
            </div>
            <div class="contact-placeholder">
                <p><span>Email</span> <a href="mailto:blm.devteam@gmail.com">blm.devteam@gmail.com</a></p>
                <p><span>Social</span> <a href="https://github.com/Glazyme/ci4-web3prelims" target="_blank" rel="noopener noreferrer">GitHub</a></p>
                <a class="button button-light" href="<?= base_url('contact') ?>">Open contact form <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>