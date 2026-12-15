<?= $this->include('includes/head') ?>
<?= $this->include('includes/nav') ?>

<main>
    <section class="hero hero-home">
        <div class="container hero-layout">
            <div class="hero-copy-block">
                <p class="eyebrow">Independent minds. Shared direction.</p>
                <h1>Three developers.<br><span>One idea at a time.</span></h1>
                <p class="hero-copy">We are Benjie, Louise, and Mary Joy — three aspiring developers building our skills, exploring technology, and working toward a shared goal.</p>
                <div class="hero-actions">
                    <a class="button button-light" href="<?= base_url('developers') ?>">Meet the developers <span aria-hidden="true">↗</span></a>
                    <a class="button button-ghost" href="<?= base_url('projects') ?>">Explore projects</a>
                </div>
            </div>
            <div class="hero-art" aria-label="Decorative development team graphic" role="img">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="orbit-center"><span>&lt;/&gt;</span><small>BUILD<br>TOGETHER</small></div>
                <span class="orbit-tag tag-top">IDEAS →</span>
                <span class="orbit-tag tag-bottom">LEARN / MAKE / GROW</span>
                <span class="orbit-dot dot-one"></span>
                <span class="orbit-dot dot-two"></span>
                <span class="orbit-dot dot-three"></span>
            </div>
        </div>
        <div class="hero-bottom container">
            <span>TEAM PORTFOLIO</span>
            <span>CALAPAN · PHILIPPINES</span>
        </div>
    </section>

    <section class="section-block container">
        <div class="section-heading">
            <p class="eyebrow">About our team</p>
            <h2>Curiosity turns into craft.</h2>
            <p>We are a group of three aspiring developers with a shared interest in technology. We value collaboration, creativity, dedication, and learning through the process of making.</p>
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
                    <a class="text-link" href="<?= base_url('developers') ?>#<?= esc(strtolower(str_replace(' ', '-', $member['name']))) ?>">View profile <span aria-hidden="true">↗</span></a>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="section-link-row">
            <a class="button button-dark" href="<?= base_url('about') ?>">More about our team</a>
            <a class="text-link" href="<?= base_url('developers') ?>">Full developer information <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="home-feature">
        <div class="container feature-grid">
            <div>
                <p class="eyebrow">The work in progress</p>
                <h2>Every project is a chance to learn something new.</h2>
            </div>
            <div>
                <p>Explore our sample projects, learn more about our school, or reach out through the contact page. We would love to hear from you.</p>
                <a class="button button-light" href="<?= base_url('projects') ?>">See our projects <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>