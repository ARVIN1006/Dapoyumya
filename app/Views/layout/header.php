<?php
$session = session();

$userName = $session->get('name') ?? 'Pengguna';
$userRole = $session->get('role') ?? 'Guest';
$userFoto = $session->get('foto_profil');

// Cek file foto
$photoPath = 'uploads/profile/' . $userFoto;
if (!empty($userFoto) && file_exists(FCPATH . $photoPath)) {
    $avatarUrl = base_url($photoPath);
} else {
    $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=random&color=fff';
}
?>

<style>
    /* Styling untuk Hasil Search */
    #searchResults {
        max-height: 400px;
        overflow-y: auto;
    }

    .search-item {
        cursor: pointer;
        padding: 10px;
        border-bottom: 1px solid #eee;
        transition: background 0.2s;
    }

    .search-item:hover {
        background-color: #f8f9fa;
    }

    .search-category {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #888;
        font-weight: bold;
        margin-bottom: 2px;
    }

    .search-title {
        font-weight: 600;
        color: #333;
        font-size: 1rem;
    }

    .search-detail {
        font-size: 0.85rem;
        color: #666;
    }

    .app-header {
        border-bottom: none !important;
        box-shadow: none !important;
    }

    .modal.fade .modal-dialog {
        transition: transform 0.2s ease-out;
        transform: scale(0.95);
    }

    .modal.show .modal-dialog {
        transform: scale(1);
    }

    .nav-link-search {
        color: rgba(255, 255, 255, 0.7) !important;
        transition: color 0.3s;
    }

    .nav-link-search:hover {
        color: #ffffff !important;
    }
</style>

<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="<?= base_url('dashboard') ?>" class="nav-link">Home</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link nav-link-search" href="#" data-bs-toggle="modal" data-bs-target="#globalSearchModal" role="button">
                    <i class="bi bi-search"></i> <span class="d-none d-md-inline ms-1 small">Search</span>
                </a>
            </li>

            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img
                        src="<?= $avatarUrl ?>"
                        class="user-image rounded-circle shadow"
                        alt="User Image"
                        style="object-fit: cover;" />
                    <span class="d-none d-md-inline"><?= esc($userName) ?></span>
                </a>

                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                    <li class="user-header" style="background-color: #8B0000; color: #ffffff;">
                        <img
                            src="<?= $avatarUrl ?>"
                            class="rounded-circle shadow"
                            alt="User Image"
                            style="width: 90px; height: 90px; object-fit: cover; border: 3px solid rgba(255,255,255,0.3);" />
                        <p>
                            <?= esc($userName) ?>
                            <small><?= ucfirst(esc($userRole)) ?></small>
                        </p>
                    </li>

                    <li class="user-footer bg-light">
                        <a href="<?= base_url('profile') ?>" class="btn btn-warning btn-flat" style="font-weight: bold;">Profile</a>

                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-flat float-end">Sign out</a>
                    </li>

                </ul>
            </li>
        </ul>
    </div>
</nav>

<div class="modal fade" id="globalSearchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg mt-5">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control border-0 shadow-none text-dark" id="globalSearchInput" placeholder="Cari Menu, Produk, Lunas, Utang, Transaksi..." autocomplete="off">
                    <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body pt-0">
                <hr class="mt-0">
                <div id="searchLoading" class="text-center py-3 d-none">
                    <div class="spinner-border text-secondary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div id="searchResults">
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-keyboard display-6"></i>
                        <p class="mt-2">Ketik kata kunci untuk mulai mencari.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('globalSearchInput');
        const searchResults = document.getElementById('searchResults');
        const searchLoading = document.getElementById('searchLoading');
        const searchModal = document.getElementById('globalSearchModal');
        let timeout = null;

        // Shortcut Ctrl + K
        document.addEventListener('keydown', function(event) {
            if (event.ctrlKey && event.key === 'k') {
                event.preventDefault();
                const modal = new bootstrap.Modal(searchModal);
                modal.show();
            }
        });

        // Fokus otomatis
        searchModal.addEventListener('shown.bs.modal', function() {
            searchInput.focus();
        });

        searchInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            const query = this.value.trim();

            if (query.length < 2) {
                searchResults.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="bi bi-keyboard display-6"></i>
                    <p class="mt-2">Ketik minimal 2 karakter...</p>
                </div>`;
                return;
            }

            timeout = setTimeout(function() {
                performSearch(query);
            }, 400);
        });

        function performSearch(query) {
            searchLoading.classList.remove('d-none');
            searchResults.classList.add('d-none');

            // Fetch ke URL global-search
            fetch(`<?= base_url('search') ?>?q=${encodeURIComponent(query)}`)
                .then(response => {
                    // Cek apakah response OK (bukan 404 atau 500)
                    if (!response.ok) {
                        throw new Error(`Server Error: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    let html = '';

                    if (data.length === 0) {
                        html = `
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-emoji-frown display-6"></i>
                            <p class="mt-2">Tidak ditemukan hasil untuk "${query}"</p>
                        </div>`;
                    } else {
                        html = '<div class="list-group list-group-flush">';
                        data.forEach(item => {
                            html += `
                            <a href="${item.url}" class="list-group-item list-group-item-action search-item">
                                <div class="search-category text-primary">${item.category}</div>
                                <div class="search-title">${item.title}</div>
                                <div class="search-detail">${item.detail}</div>
                            </a>
                        `;
                        });
                        html += '</div>';
                    }
                    searchResults.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Tampilkan pesan error spesifik jika Rute belum dibuat
                    let msg = 'Terjadi kesalahan koneksi.';
                    if (error.message.includes('404')) {
                        msg = 'Fitur Search belum didaftarkan di Routes.php (Error 404).';
                    }
                    searchResults.innerHTML = `<div class="text-center text-danger py-3"><i class="bi bi-exclamation-triangle me-2"></i>${msg}</div>`;
                })
                .finally(() => {
                    searchLoading.classList.add('d-none');
                    searchResults.classList.remove('d-none');
                });
        }
    });
</script>