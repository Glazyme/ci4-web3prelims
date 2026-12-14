<?= $this->include('includes/head') ?>
<?= $this->include('includes/nav') ?>

<main>
    <section class="page-hero">
        <div class="container page-hero-inner">
            <p class="eyebrow">About the team</p>
            <h1>Different perspectives.<br><span>One shared goal.</span></h1>
            <p>We are Benjie, Louise, and Mary Joy, three aspiring developers learning and creating together through this portfoliogit add .</p>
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
                <a class="text-link" href="<?= base_url('developers') ?>">Every member brings a different strength, and together we turn ideas into working websites. <span aria-hidden="true">↗</span></a>
            </div>
        </div>

        <div class="member-grid">
            <?php foreach ($members as $member): ?>
                <article class="member-card">
                    <div class="profile-placeholder" role="img" aria-label="Profile image placeholder for <?= esc($member['name']) ?>">
                        <span><?= esc($member['avatar']) ?></span>
                        <small>PHOTO<br>PLACEHOLDER</small>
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
</main>

<?= $this->include('includes/footer') ?>
