
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show app-feedback" role="status">
        <span class="app-feedback-icon" aria-hidden="true">✓</span>
        <div class="app-feedback-content">
            <strong>Thành công</strong>
            <p>{{ session('success') }}</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng thông báo"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show app-feedback" role="alert">
        <span class="app-feedback-icon" aria-hidden="true">!</span>
        <div class="app-feedback-content">
            <strong>Đã có lỗi xảy ra</strong>
            <p>{{ session('error') }}</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng thông báo"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show app-feedback" role="alert">
        <span class="app-feedback-icon" aria-hidden="true">!</span>
        <div class="app-feedback-content">
            <strong>Vui lòng kiểm tra lại thông tin</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng thông báo"></button>
    </div>
@endif
    