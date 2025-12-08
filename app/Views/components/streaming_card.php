<?php if (isset($stream['fallback'])): ?>
    <div class="col-12">
        <div class="card shadow-sm streaming-card h-100">
            <div class="card-body text-center">
                <div class="streaming-icon">
                    <i class="fas fa-video-slash"></i>
                </div>
                <h5 class="card-title">Live Streaming</h5>
                <p class="card-text text-muted"><?= $stream['message'] ?></p>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="col-md-6">
        <div class="card shadow-sm streaming-card h-100">
            <div class="card-img-top position-relative">
                <img src="<?= $stream['thumbnail'] ?>" class="img-fluid" alt="<?= esc($stream['title']) ?>">
                <div class="status-badge <?= $stream['status'] === 'live' ? 'live' : 'upcoming' ?>">
                    <?= $stream['status'] === 'live' ? 'LIVE NOW' : 'Scheduled' ?>
                </div>
            </div>
            <div class="card-body">
                <h6 class="card-title text-truncate" title="<?= esc($stream['title']) ?>">
                    <?= esc($stream['title']) ?>
                </h6>
                <?php if ($stream['status'] === 'upcoming' && $stream['scheduledStartTime']): ?>
                    <p class="card-text small text-muted">
                        <i class="fas fa-calendar-alt"></i>
                        <?= date('d M Y, H:i', strtotime($stream['scheduledStartTime'])) ?> WIB
                    </p>
                <?php endif; ?>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="https://www.youtube.com/watch?v=<?= $stream['videoId'] ?>" target="_blank" class="btn btn-streaming">
                        <i class="fab fa-youtube"></i> Tonton
                    </a>
                    <button class="btn btn-outline-secondary btn-sm" onclick="openEmbedModal('<?= $stream['embedUrl'] ?>', '<?= esc($stream['title']) ?>')">
                        <i class="fas fa-play"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
