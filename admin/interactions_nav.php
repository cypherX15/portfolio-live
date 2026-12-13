<?php
/**
 * Top Sub-Navigation Bar for Interactions (Access Requests, Comments, Messages)
 */
$subPage = basename($_SERVER['PHP_SELF']);
?>
<div class="top-subnav">
    <a href="access_requests.php" class="top-subnav-link <?= $subPage === 'access_requests.php' ? 'active' : '' ?>">
        <i class="fas fa-shield-alt"></i>
        <span>Access Requests</span>
        <?php if (!empty($pendingAccessCount)): ?>
            <span class="subnav-badge badge-warning"><?= (int)$pendingAccessCount ?></span>
        <?php endif; ?>
    </a>
    <a href="comments.php" class="top-subnav-link <?= $subPage === 'comments.php' ? 'active' : '' ?>">
        <i class="fas fa-comments"></i>
        <span>Comments</span>
        <?php if (!empty($pendingCommentsCount)): ?>
            <span class="subnav-badge badge-cyan"><?= (int)$pendingCommentsCount ?></span>
        <?php endif; ?>
    </a>
    <a href="messages.php" class="top-subnav-link <?= $subPage === 'messages.php' ? 'active' : '' ?>">
        <i class="fas fa-envelope"></i>
        <span>Messages</span>
        <?php if (!empty($unreadMsgCount)): ?>
            <span class="subnav-badge badge-success"><?= (int)$unreadMsgCount ?></span>
        <?php endif; ?>
    </a>
</div>
