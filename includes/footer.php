<?php
$assetBase = isset($assetBase) ? $assetBase : '';
?>
    <!-- Minimal Modern Footer -->
    <footer class="footer" <?= !empty($hideNavbar) ? 'style="padding:1.5rem 1.5rem;"' : '' ?>>
        <div class="footer-inner">
            <?php if (empty($hideNavbar)): ?>
            <div class="footer-two-col">
                <div class="footer-col-left">
                    <div class="footer-social">
                        <a href="https://github.com/cypherX15" target="_blank" rel="noopener" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="mailto:anila994785@gmail.com" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="<?= $assetBase ?>Resume .pdf" download title="Resume">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-col-right">
                    <div class="footer-col-title">Navigation</div>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $assetBase ?>index.php#home">Home</a></li>
                        <li><a href="<?= $assetBase ?>index.php#about">About</a></li>
                        <li><a href="<?= $assetBase ?>index.php#projects">Projects</a></li>
                        <li><a href="<?= $assetBase ?>index.php#skills">Skills</a></li>
                        <li><a href="<?= $assetBase ?>index.php#contact">Contact</a></li>
                    </ul>
                </div>
            </div>
            <?php endif; ?>

            <div class="footer-bottom" <?= !empty($hideNavbar) ? 'style="border-top:none;padding-top:0;"' : '' ?>>
                <p class="footer-copy">
                    &copy; <?= date('Y') ?> Anila S &bull; Palakkad, Kerala, India
                </p>
            </div>
        </div>
    </footer>

    <script src="<?= $assetBase ?>assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?: time() ?>"></script>
</body>
</html>
