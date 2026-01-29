<div class="support-article-sidebar sticky-sidebar">
    <h5>Diğer Hizmetler</h5>
    <div class="bg-light p-5 mt-4 rounded-custom quick-support">
        <?php $i = 1; foreach ($allModules as $item): ?>
        <?php if($item['url'] != CURRENT_PATH): ?>
        <a href="<?= $item['url'] ?>" class="text-decoration-none text-muted d-flex align-items-center py-2">
            <div class="quick-support-icon rounded-circle bg-success-soft me-3">
                <span class="text-primary p-3"><b><?= $i ?></b></span>
            </div>
            <div class="contact-option-text"><?= $item['title'] ?></div>
        </a>
        <?php $i++; endif; ?>
        <?php endforeach; ?>
    </div>
</div>