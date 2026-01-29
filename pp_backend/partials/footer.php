            </div>
        </main>

        <footer class="py-4 bg-light mt-auto border-top">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">
                        &copy; <?= date('Y') ?> Portofolio Admin
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/js/scripts.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('.datatable').DataTable({
        pageLength: 5,
        lengthMenu: [[5,10,25,50],[5,10,25,50]],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            emptyTable: "Tidak ada data di tabel",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });
});
</script>

<script>
// Auto-hide bootstrap alerts after 5 seconds
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach((el) => {
            if (!el.classList.contains('show')) return;
            const bsAlert = window.bootstrap ? bootstrap.Alert.getOrCreateInstance(el) : null;
            if (bsAlert) {
                bsAlert.close();
            } else {
                el.classList.remove('show');
                el.remove();
            }
        });
    }, 3000);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Jika ada notifikasi angka di sidebar, tampilkan pesan selamat datang/info
    var notifCount = <?= $notif_kontak ?>;
    if (notifCount > 0) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
        });

        Toast.fire({
            icon: 'info',
            title: 'Ada ' + notifCount + ' pesan kontak baru belum dibaca!'
        });
    }
});
</script>
</body>
</html>
