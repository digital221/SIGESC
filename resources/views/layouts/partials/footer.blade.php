<footer class="content-footer footer bg-footer-theme">
    <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
        <div class="mb-2 mb-md-0">
            © {{ date('Y') }}
            <a href="{{ $consulateInfo['website'] ?? '#' }}" target="_blank"
                class="footer-link fw-bolder">{{ $consulateInfo['name'] ?? config('app.name') }}</a>
        </div>
        <div>
            <a href="{{ $consulateInfo['website'] ?? '#' }}" class="footer-link me-4" target="_blank">Site web</a>
            <a href="mailto:{{ $consulateInfo['email'] ?? '#' }}" class="footer-link me-4">Contact</a>
            <a href="tel:{{ $consulateInfo['phone'] ?? '#' }}" class="footer-link">Téléphone</a>
        </div>
    </div>
</footer>
