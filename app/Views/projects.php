<?= $this->include('includes/head') ?>
<?= $this->include('includes/nav') ?>

<main class="projects-page">
    <section class="projects-hero">
        <div class="container projects-hero-inner">
            <p class="eyebrow">Selected work / Academic projects</p>
            <h1>Our Projects</h1>
            <p>Explore sample academic projects that highlight our group's ideas, creativity, and technical skills. The project details are managed in a JavaScript sample array and can be updated as our work grows.</p>
            <div class="projects-summary">
                <span><strong id="projectCount">06</strong> sample projects</span>
                <span><strong>03</strong> project categories</span>
                <span><strong>2025—2026</strong> project years</span>
            </div>
        </div>
    </section>

    <section class="container projects-content" aria-labelledby="projects-heading">
        <div class="projects-section-heading">
            <div>
                <p class="eyebrow">Browse the collection</p>
                <h2 id="projects-heading">Academic work and ideas</h2>
            </div>
            <p id="projectResultCount" class="project-result-count" aria-live="polite"></p>
        </div>
        <div id="projectFilters" class="project-filters" aria-label="Filter projects by category"></div>
        <div id="projectGrid" class="projects-grid" aria-live="polite"></div>
        <noscript>
            <p class="projects-noscript">Please enable JavaScript to view the project collection.</p>
        </noscript>
    </section>
</main>

<script src="<?= base_url('js/projects.js') ?>" defer></script>
<?= $this->include('includes/footer') ?>
