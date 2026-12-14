<?= $this->include('includes/head') ?>
<?= $this->include('includes/nav') ?>

<main class="container page-content">
    <header class="page-heading">
        <p class="eyebrow">Get in touch</p>
        <h1>Contact our team</h1>
        <p>Complete the form below. This sample form validates your input but does not store or send submissions.</p>
    </header>

    <?php if ($sent): ?>
        <div class="alert alert-success" role="status">Thanks! Your form passed validation. This demo did not save or send your message.</div>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-1">Please correct the following:</p>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="contact-form" method="post" action="<?= base_url('contact') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input class="form-control" id="name" name="name" type="text" value="<?= esc($old['name'] ?? '') ?>" required minlength="2" maxlength="100">
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="<?= esc($old['email'] ?? '') ?>" required maxlength="254">
        </div>
        <div class="mb-3">
            <label class="form-label" for="subject">Subject</label>
            <input class="form-control" id="subject" name="subject" type="text" value="<?= esc($old['subject'] ?? '') ?>" required minlength="3" maxlength="150">
        </div>
        <div class="mb-3">
            <label class="form-label" for="message">Message</label>
            <textarea class="form-control" id="message" name="message" rows="6" required minlength="10" maxlength="2000"><?= esc($old['message'] ?? '') ?></textarea>
        </div>
        <button class="button" type="submit">Submit message</button>
    </form>
</main>

<?= $this->include('includes/footer') ?>
