<?= $this->include('includes/head') ?>
<?= $this->include('includes/nav') ?>

<main>
    <section class="page-hero">
        <div class="container page-hero-inner">
            <p class="eyebrow">About the team</p>
            <h1>Different perspectives.<br><span>One shared goal.</span></h1>
            <p>We are Benjie, Louise, and Mary Joy, three aspiring developers learning and creating together through this portfolio.</p>
        </div>
    </section>

    <section class="section-block container">
        <div class="about-story">
            <div>
                <p class="eyebrow">Who we are</p>
                <h2>Growing through collaboration.</h2>
            </div>
            <div class="story-copy">
                <p>Our group is united by a shared interest in technology and a goal of growing as developers. We bring our ideas together, approach challenges with curiosity, and learn from each step of the process.</p>
                <p>Creativity, dedication, and collaboration shape how we work as a team. This portfolio is a place to share our work and document what we are learning.</p>
                <p>Every member brings a different strength, and together we turn ideas into working websites.</p>
                <a class="text-link" href="<?= base_url('developers') ?>">Get to know each developer <span aria-hidden="true">↗</span></a>
            </div>
        </div>

        <div class="member-grid">
            <?php foreach ($members as $member): ?>
                <article class="member-card">
                    <div class="profile-placeholder" role="img" aria-label="Profile photo of <?= esc($member['name']) ?>">
                        <?php if (! empty($member['photo'])): ?>
                            <img src="<?= base_url($member['photo']) ?>" alt="<?= esc($member['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <span><?= esc($member['avatar']) ?></span>
                            <small>PHOTO<br>PLACEHOLDER</small>
                        <?php endif; ?>
                    </div>
                    <div class="member-meta"><?= esc($member['designation']) ?></div>
                    <h3><?= esc($member['name']) ?></h3>
                    <p><?= esc($member['bio']) ?></p>
                    <div class="skill-list">
                        <?php foreach ($member['skills'] as $skill): ?>
                            <span><?= esc($skill) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <p class="contribution-copy"><strong>Team contribution:</strong> <?= esc($member['contribution']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="values-strip">
        <div class="container values-strip-inner">
            <p class="eyebrow">What guides us</p>
            <div class="value-chips">
                <span>Teamwork</span>
                <span>Creativity</span>
                <span>Dedication</span>
                <span>Continuous learning</span>
                <span>Communication</span>
                <span>Adaptability</span>
            </div>
        </div>
    </section>

    <section class="section-block container" id="how-we-work">
        <div class="section-heading">
            <p class="eyebrow">How we work</p>
            <h2>Our team workflow.</h2>
            <p>Every page of this portfolio goes through the same simple process.</p>
        </div>
        <div class="values-grid">
            <article class="value-card">
                <span>01</span>
                <h3>Plan</h3>
                <p>We divide the pages by module so each member knows what to build.</p>
            </article>
            <article class="value-card">
                <span>02</span>
                <h3>Build</h3>
                <p>We work on our own branches and save progress through small, clear commits.</p>
            </article>
            <article class="value-card">
                <span>03</span>
                <h3>Review</h3>
                <p>A teammate checks every pull request before it is merged into the main branch.</p>
            </article>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>