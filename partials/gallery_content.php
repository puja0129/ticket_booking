<?php
$gallery_items = [
    ['img' => 'images/SS_LeylandMindBus2x2.jpg', 'title' => 'Leyland Midi Bus (2x2)', 'cat' => 'specs', 'label' => 'Coach Specs', 'cover' => false],
    ['img' => 'images/SS_Luxury2x2.jpg', 'title' => 'Luxury Coach (2x2)', 'cat' => 'specs', 'label' => 'Coach Specs', 'cover' => false],
    ['img' => 'images/SS_SleeperCoach2x1.jpg', 'title' => 'Sleeper Coach (2x1)', 'cat' => 'specs', 'label' => 'Coach Specs', 'cover' => false],
    ['img' => 'images/SS_SuperExpress3x2.jpg', 'title' => 'Super Express (3x2)', 'cat' => 'specs', 'label' => 'Coach Specs', 'cover' => false],
    ['img' => 'images/specialServices_img09.jpg', 'title' => 'GSRTC Premium Express', 'cat' => 'fleet', 'label' => 'Fleet Photo', 'cover' => true],
    ['img' => 'images/specialServices_img02.jpg', 'title' => 'Intercity Coach Service', 'cat' => 'fleet', 'label' => 'Fleet Photo', 'cover' => true],
    ['img' => 'images/specialServices_img01.jpg', 'title' => 'Executive Blue-Silver Coach', 'cat' => 'fleet', 'label' => 'Fleet Photo', 'cover' => true],
    ['img' => 'images/sleeper.jpeg', 'title' => 'Overnight Sleeper Berth', 'cat' => 'fleet', 'label' => 'Fleet Photo', 'cover' => true],
];
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-images mr-2"></i>GSRTC Photo Gallery</h1>
        <p>Explore coach specifications, seating layouts, and special service buses across the GSRTC fleet.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4" style="gap: 10px;">
            <div class="d-flex flex-wrap" style="gap: 8px;" role="group" aria-label="Filter gallery">
                <button type="button" class="gsrtc-btn gsrtc-btn-navy gallery-filter-btn" data-filter="all">All Photos (<?php echo count($gallery_items); ?>)</button>
                <button type="button" class="gsrtc-btn gsrtc-btn-light gallery-filter-btn" data-filter="specs">Coach Specifications</button>
                <button type="button" class="gsrtc-btn gsrtc-btn-light gallery-filter-btn" data-filter="fleet">Special Services</button>
            </div>
            <span class="small text-muted"><i class="fa-solid fa-magnifying-glass-plus mr-1"></i>Click any photo to zoom</span>
        </div>

        <div class="gallery-grid" id="gsrtcGalleryGrid">
            <?php foreach ($gallery_items as $item): ?>
                <div class="gallery-card" data-category="<?php echo htmlspecialchars($item['cat'], ENT_QUOTES, 'UTF-8'); ?>"
                     data-img="<?php echo htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8'); ?>"
                     data-title="<?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="gallery-thumb <?php echo $item['cover'] ? 'is-cover' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="gallery-caption">
                        <h5><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header">
                <h5 class="modal-title" id="lightboxTitle">GSRTC Fleet Photo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center bg-light p-3">
                <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" id="lightboxImg" alt="Preview" class="img-fluid rounded" style="max-height: 75vh;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btns = document.querySelectorAll('.gallery-filter-btn');
    var cards = document.querySelectorAll('.gallery-card');

    btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = this.getAttribute('data-filter');
            btns.forEach(function (b) {
                b.className = 'gsrtc-btn gsrtc-btn-light gallery-filter-btn';
            });
            this.className = 'gsrtc-btn gsrtc-btn-navy gallery-filter-btn';

            cards.forEach(function (card) {
                var cat = card.getAttribute('data-category');
                card.style.display = (filter === 'all' || cat === filter) ? 'flex' : 'none';
            });
        });
    });

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            var src = this.getAttribute('data-img');
            var title = this.getAttribute('data-title');
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightboxTitle').textContent = title;
            if (window.jQuery && jQuery.fn.modal) {
                jQuery('#galleryLightboxModal').modal('show');
            }
        });
    });
});
</script>
