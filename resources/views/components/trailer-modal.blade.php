<div
    class="modal fade"
    id="trailerModal"
    tabindex="-1"
    aria-labelledby="trailerModalLabel"
    aria-hidden="true"
    data-trailer-modal
>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h2 class="modal-title h5" id="trailerModalLabel">Trailer phim</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <video class="w-100 h-100 object-fit-contain d-none" controls playsinline data-trailer-video></video>
                    <iframe
                        class="w-100 h-100 d-none"
                        title="Trailer phim"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                        data-trailer-iframe
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
