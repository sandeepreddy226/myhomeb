        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core Admin JS -->
    <script src="<?php echo ASSETS_URL; ?>js/admin-navbar.js" defer></script>
    <script src="<?php echo ASSETS_URL; ?>js/admin-sidebar.js" defer></script>

    <!-- Page Specific JS -->
    <?php if (!empty($page_js)): ?>
        <?php if (is_array($page_js)): ?>
            <?php foreach ($page_js as $js): ?>
                <script src="<?php echo ASSETS_URL; ?>js/<?php echo $js; ?>" defer></script>
            <?php endforeach; ?>
        <?php else: ?>
            <script src="<?php echo ASSETS_URL; ?>js/<?php echo $page_js; ?>" defer></script>
        <?php endif; ?>
    <?php endif; ?>

</body>
</html>
