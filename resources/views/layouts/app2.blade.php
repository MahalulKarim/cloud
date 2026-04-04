<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>{{ config('app.name', 'MyCloud') }}</title>
    <style>

      /* Paksa navbar tidak membungkus ke bawah */
    .container-fluid {
        flex-wrap: nowrap !important;
    }

    /* Atur lebar logo di mobile agar tidak makan tempat */
    .navbar-brand {
        margin-right: 0.5rem;
    }

    /* Form pencarian harus bisa menyusut */
    .search-form {
        min-width: 0; /* Penting agar flex-grow bekerja dengan benar */
    }

    .search-input-group {
        border-radius: 10px;
        background-color: #f1f5f9;
        display: flex;
        align-items: center;
        padding: 0 10px;
    }

    /* Kecilkan padding input di mobile */
    @media (max-width: 576px) {
        .search-input {
            padding: 8px 5px !important;
            font-size: 14px;
        }
        .search-icon {
            font-size: 0.9rem;
        }
        .navbar-custom {
            padding: 0.5rem 0.5rem;
        }
    }

      .navbar-custom {
        padding: 0.75rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Modern Search Bar */
    .search-form {
        max-width: 700px;
    }

    .search-input-group {
        position: relative;
        display: flex;
        align-items: center;
        background-color: #f1f5f9; /* Soft grey background */
        border-radius: 12px;
        padding: 2px 15px;
        transition: all 0.3s ease;
    }

    .search-input-group:focus-within {
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        border: 1px solid #4f46e5;
    }

    .search-icon {
        color: #94a3b8;
        font-size: 1.1rem;
    }

    .search-input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 10px 12px;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .clear-search {
        color: #cbd5e1;
        transition: color 0.2s;
    }

    .clear-search:hover {
        color: #64748b;
    }

    /* Profile Link Effect */
    .profile-link {
        display: block;
        padding: 2px;
        border-radius: 50%;
        transition: transform 0.2s;
    }

    .profile-link:hover {
        transform: scale(1.05);
    }

    /* Responsivitas Mobile */
    @media (max-width: 576px) {
        .navbar-custom {
            padding: 0.5rem 1rem;
        }
        .search-input::placeholder {
            color: transparent; /* Sembunyikan placeholder jika layar terlalu sempit */
        }
    }
    /* Styling Dasar Tombol */
    .btn-custom-outline, .btn-custom-primary {
        border-radius: 12px; /* Membuat sudut lebih bulat dan modern */
        padding: 8px 20px;
        font-size: 0.875rem;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid transparent;
    }

    /* Tombol Outline (Folder) */
    .btn-custom-outline {
        background-color: #ffffff;
        border-color: #e0e6ed;
        color: #475569;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .btn-custom-outline:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    }

    /* Tombol Primary (Unggah) */
    .btn-custom-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
    }

    .btn-custom-primary:hover {
        filter: brightness(1.1);
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(59, 130, 246, 0.35);
        color: white;
    }

    /* Efek Tekan */
    .btn-custom-outline:active, .btn-custom-primary:active {
        transform: translateY(0);
        box-shadow: none;
    }

    .fw-600 { font-weight: 600; }

    /* Styling Modal */
    .custom-modal {
        border-radius: 20px; /* Sudut sangat bulat seperti UI modern */
        border: none;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Styling Input di dalam Modal */
    .custom-input {
        background-color: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.2s ease;
        font-size: 1rem;
    }

    .custom-input:focus {
        background-color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        outline: none;
    }

    /* Tombol Primary Custom (Gunakan yang sudah kita buat tadi) */
    .btn-custom-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        color: white;
        border-radius: 12px;
        padding: 10px 24px;
        border: none;
        font-weight: 600;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
    }

    .btn-custom-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(59, 130, 246, 0.35);
        filter: brightness(1.1);
        color: white;
    }

    /* Kotak Area Unggah */
    .upload-area {
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        background-color: #f8fafc;
        transition: all 0.2s ease;
    }

    .upload-area:hover {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }

    /* Mempercantik Input File Default */
    .custom-input-file::file-selector-button {
        background-color: #4f46e5;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        margin-right: 15px;
        cursor: pointer;
        transition: 0.2s;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .custom-input-file::file-selector-button:hover {
        background-color: #3730a3;
    }

    .custom-input-file {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 0.9rem;
    }

    /* Mengatur agar iframe atau gambar dalam preview selalu proporsional */
    #previewContent iframe {
        border: none;
        width: 100%;
        height: 70vh;
    }

    #previewContent img {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    /* Z-index agar header modal tidak tertutup konten */
    .z-index-1 {
        z-index: 1;
    }

    /* Dark mode body khusus modal preview */
    .modal-body.bg-dark {
        background-color: #1a1d21 !important; /* Warna hitam keabuan yang lebih soft */
    }


    /* Card saat diceklis */
    .item-selectable.selected {
        border: 2px solid #4f46e5 !important;
        background-color: #eff6ff;
    }

    /* Memperbesar Checkbox agar mudah diklik di mobile */
    .item-checkbox {
        width: 1.2rem;
        height: 1.2rem;
        cursor: pointer;
        border-radius: 4px;
        border: 2px solid #cbd5e1;
    }

    .item-checkbox:checked {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }


</style>
  </head>
  <body>
<nav class="navbar navbar-custom bg-white">
    <div class="container-fluid d-flex flex-nowrap align-items-center">
        
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center me-2 me-md-4" href="{{ url('/') }}">
            <i class="bi bi-cloud-check-fill fs-3"></i>
            <span class="d-none d-lg-inline ms-2">{{ config('app.name', 'MyCloud') }}</span>
        </a>
        
        <form action="{{ route('dashboard') }}" method="GET" class="search-form flex-grow-1">
            <div class="search-input-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="search" class="form-control search-input" 
                       placeholder="Cari..." value="{{ request('search') }}">
            </div>
        </form>

        <div class="ms-2 flex-shrink-0">
            <div class="dropdown">
                <a href="#" class="profile-link shadow-sm" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=4f46e5&color=fff" 
                         alt="profile" class="rounded-circle" width="32" height="32">
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2">
                    <li><h6 class="dropdown-header text-truncate" style="max-width: 150px;">{{ Auth::user()->name }}</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</nav>
    @yield('content')

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
      const Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
              toast.addEventListener('mouseenter', Swal.stopTimer)
              toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
      });

      // Cek Session Success dari Controller
      @if(session('success'))
          Toast.fire({
              icon: 'success',
              title: "{{ session('success') }}"
          });
      @endif

      // Cek Session Error
      @if(session('error'))
          Toast.fire({
              icon: 'error',
              title: "{{ session('error') }}"
          });
      @endif
  </script>
  <script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const form = this.closest('.form-delete');
            
            Swal.fire({
                title: 'Hapus Folder?',
                text: "Folder akan dipindahkan ke tempat sampah.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const previewModal = document.getElementById('previewModal');
    const previewContent = document.getElementById('previewContent');
    const previewTitle = document.getElementById('previewTitle');
    const downloadBtn = document.getElementById('previewDownloadBtn');

    document.querySelectorAll('.btn-preview').forEach(button => {
        button.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            const type = this.getAttribute('data-type');
            const name = this.getAttribute('data-name');

            previewTitle.innerText = name;
            downloadBtn.href = url;
            previewContent.innerHTML = ''; // Reset konten

            if (type.includes('image')) {
                previewContent.innerHTML = `<img src="${url}" class="img-fluid" style="max-height: 80vh;">`;
            } 
            else if (type === 'application/pdf') {
                previewContent.innerHTML = `<iframe src="${url}" width="100%" height="600px" style="border: none;"></iframe>`;
            } 
            else if (type.includes('video')) {
                previewContent.innerHTML = `<video controls class="w-100" style="max-height: 80vh;"><source src="${url}" type="${type}"></video>`;
            } 
            else if (type.includes('text') || type.includes('json')) {
                // Untuk file teks, kita coba fetch dan tampilkan (opsional)
                previewContent.innerHTML = `<iframe src="${url}" width="100%" height="500px" class="bg-white"></iframe>`;
            }
            else {
                previewContent.innerHTML = `<div class="text-white text-center">
                    <i class="bi bi-file-earmark-lock" style="font-size: 5rem;"></i>
                    <p>Pratinjau tidak tersedia untuk tipe file ini.</p>
                </div>`;
            }
        });
    });

    // Bersihkan konten saat modal ditutup (agar video berhenti berputar)
    previewModal.addEventListener('hidden.bs.modal', function () {
        previewContent.innerHTML = '';
    });
});
</script>
<script>
    function confirmSingleDelete(formId) {
    Swal.fire({
        title: 'Hapus Item?',
        text: "Item yang dihapus mungkin tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const targetForm = document.getElementById(formId);
            if (targetForm) {
                targetForm.submit();
            } else {
                Swal.fire('Error', 'Form tidak ditemukan!', 'error');
            }
        }
    });
}

function confirmMultiDelete() {
    // Hitung berapa banyak item yang dipilih untuk ditampilkan di pesan
    const folderCount = document.querySelectorAll('input[name="selected_folders[]"]:checked').length;
    const fileCount = document.querySelectorAll('input[name="selected_files[]"]:checked').length;
    const total = folderCount + fileCount;

    Swal.fire({
        title: 'Hapus ' + total + ' item terpilih?',
        text: "Semua folder dan file yang Anda pilih akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus Semua!',
        cancelButtonText: 'Batal',
        reverseButtons: true // Membuat tombol 'Batal' di kiri dan 'Hapus' di kanan
    }).then((result) => {
        if (result.isConfirmed) {
            // Jalankan submit pada form utama
            document.getElementById('multiDeleteForm').submit();
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const actionsBar = document.getElementById('multiDeleteActions');
    const countLabel = document.getElementById('selectedCount');
    const cancelBtn = document.getElementById('cancelSelection');

    function updateSelection() {
        const selected = document.querySelectorAll('.item-checkbox:checked');
        const count = selected.length;
        countLabel.innerText = `${count} terpilih`;

        if (count > 0) {
            actionsBar.classList.remove('d-none');
        } else {
            actionsBar.classList.add('d-none');
        }

        checkboxes.forEach(cb => {
            const card = cb.closest('.item-selectable');
            if (cb.checked) {
                card.style.border = "2px solid #4f46e5";
                card.classList.add('bg-light');
            } else {
                card.style.border = "none";
                card.classList.remove('bg-light');
            }
        });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelection));
    cancelBtn.addEventListener('click', () => {
        checkboxes.forEach(cb => cb.checked = false);
        updateSelection();
    });
});


// 1. Konfirmasi Single Action (Restore / Force Delete)
function confirmSingleTrash(action, formId) {
    const isRestore = action === 'restore';
    Swal.fire({
        title: isRestore ? 'Pulihkan item?' : 'Hapus Permanen?',
        text: isRestore ? "Item akan dikembalikan ke folder asal." : "Data tidak akan bisa dikembalikan lagi!",
        icon: isRestore ? 'question' : 'warning',
        showCancelButton: true,
        confirmButtonColor: isRestore ? '#198754' : '#d33',
        confirmButtonText: isRestore ? 'Ya, Pulihkan' : 'Ya, Hapus Selamanya!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

// 2. Konfirmasi Multi Action (Restore / Force Delete)
function confirmMultiTrash(action) {
    const form = document.getElementById('multiTrashForm');
    const isRestore = action === 'restore';
    
    // Set Action URL dinamis
    form.action = isRestore ? "{{ route('trash.multiRestore') }}" : "{{ route('trash.multiForceDelete') }}";

    Swal.fire({
        title: isRestore ? 'Pulihkan semua yang terpilih?' : 'Hapus permanen semua yang terpilih?',
        text: isRestore ? "Item-item ini akan kembali ke drive Anda." : "Tindakan ini tidak dapat dibatalkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: isRestore ? '#198754' : '#d33',
        confirmButtonText: isRestore ? 'Ya, Pulihkan Semua' : 'Ya, Hapus Permanen!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Jika hapus permanen, tambahkan method DELETE secara dinamis
            if (!isRestore) {
                let methodInput = document.createElement("input");
                methodInput.setAttribute("type", "hidden");
                methodInput.setAttribute("name", "_method");
                methodInput.setAttribute("value", "DELETE");
                form.appendChild(methodInput);
            }
            form.submit();
        }
    });
}

// 3. Logic Checkbox (Sama seperti dashboard)
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const actionsBar = document.getElementById('multiTrashActions');
    const countLabel = document.getElementById('selectedCount');

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            const selected = document.querySelectorAll('.item-checkbox:checked').length;
            countLabel.innerText = `${selected} terpilih`;
            selected > 0 ? actionsBar.classList.remove('d-none') : actionsBar.classList.add('d-none');
        });
    });
    
    document.getElementById('cancelSelection').addEventListener('click', () => {
        checkboxes.forEach(cb => cb.checked = false);
        actionsBar.classList.add('d-none');
    });
});

function confirmClearTrash() {
    Swal.fire({
        title: 'Kosongkan Tempat Sampah?',
        text: "Semua item akan dihapus PERMANEN. Anda tidak dapat memulihkannya kembali!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Kosongkan Sekarang!',
        cancelButtonText: 'Batal',
        backdrop: `rgba(255,0,0,0.1)` // Memberi efek merah tipis pada background
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading saat proses hapus permanen massal
            Swal.fire({
                title: 'Sedang Menghapus...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });
            document.getElementById('clearTrashForm').submit();
        }
    });
}

  function copyShareLink(token) {
      // Generate URL lengkap
      const url = window.location.origin + '/s/' + token;
      
      // Salin ke Clipboard
      navigator.clipboard.writeText(url).then(() => {
          // Tampilkan notifikasi sukses
          Swal.fire({
              icon: 'success',
              title: 'Link Berhasil Disalin!',
              text: 'Siapa pun yang memiliki link ini dapat mengakses file Anda.',
              timer: 2000,
              showConfirmButton: false,
              toast: true,
              position: 'top-end'
          });
      }).catch(err => {
          console.error('Gagal menyalin link: ', err);
      });
  }

  function submitClipboard(actionUrl) {
    const form = document.getElementById('multiDeleteForm');
    
    // 1. Ubah action form ke URL copy atau cut
    form.action = actionUrl;

    // 2. Cari input _method (yang isinya DELETE) dan ubah menjadi POST
    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput) {
        methodInput.value = 'POST';
    }

    // 3. Kirim form
    form.submit();
}

function executeShare(id, type) {
    // Ambil token langsung dari Laravel Blade, bukan dari Meta Tag
    const token = "{{ csrf_token() }}"; 

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/share/toggle/${id}/${type}`;

    const hiddenToken = document.createElement('input');
    hiddenToken.type = 'hidden';
    hiddenToken.name = '_token';
    hiddenToken.value = token;
    form.appendChild(hiddenToken);

    document.body.appendChild(form);
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Memproses...',
            didOpen: () => { Swal.showLoading() }
        });
    }

    form.submit();
}

</script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>