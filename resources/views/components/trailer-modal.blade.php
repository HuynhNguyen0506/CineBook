<div class="modal fade trailer-modal" id="trailerModal" tabindex="-1"
     aria-labelledby="trailerModalLabel" aria-hidden="true" data-trailer-modal>
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content trailer-modal-content">
            <div class="modal-header trailer-modal-header">
                <div>
                    <span class="trailer-modal-eyebrow">Trailer phim</span>
                    <h5 class="modal-title" id="trailerModalLabel" data-trailer-title>Trailer</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng trailer"></button>
            </div>
            <div class="modal-body trailer-modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe data-trailer-iframe
                            title="Trailer phim"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    <video class="d-none" data-trailer-video controls playsinline></video>
                </div>
            </div>
        </div>
    </div>
</div>