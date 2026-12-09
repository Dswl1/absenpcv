import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');
const openButton = document.querySelector('[data-sidebar-open]');
const closeButton = document.querySelector('[data-sidebar-close]');

const setSidebar = (open) => {
    if (!sidebar || !overlay) return;

    sidebar.classList.toggle('-translate-x-full', !open);
    overlay.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open);
    openButton?.setAttribute('aria-expanded', open ? 'true' : 'false');

    if (open) {
        closeButton?.focus();
    } else if (openButton) {
        openButton.focus();
    }
};

openButton?.addEventListener('click', () => setSidebar(true));
closeButton?.addEventListener('click', () => setSidebar(false));
overlay?.addEventListener('click', () => setSidebar(false));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && overlay && !overlay.classList.contains('hidden')) {
        setSidebar(false);
    }
});

window.addEventListener('resize', () => {
    if (window.innerWidth < 1024) return;

    sidebar?.classList.add('-translate-x-full');
    overlay?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    openButton?.setAttribute('aria-expanded', 'false');
});

const logoutButton = document.querySelector('[data-logout]');

logoutButton?.addEventListener('click', async (event) => {
    event.preventDefault();

    const result = await Swal.fire({
        title: 'Keluar dari panel?',
        text: 'Sesi Anda akan diakhiri.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Keluar',
        cancelButtonText: 'Batal',
        buttonsStyling: false,
        customClass: {
            confirmButton: 'rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700',
            cancelButton: 'rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50',
        },
    });

    if (result.isConfirmed) {
        document.getElementById('logout-form')?.submit();
    }
});

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-confirm-delete]');

    if (!form) return;

    event.preventDefault();

    const members = Number(form.dataset.members ?? 0);
    const title = form.dataset.confirmTitle || 'Hapus divisi?';
    const message = form.dataset.confirmText || (members > 0
        ? `${form.dataset.name} memiliki ${members} anggota. Semua anggota pada divisi ini akan ikut terhapus.`
        : `Divisi ${form.dataset.name} akan dihapus permanen.`);

    const result = await Swal.fire({
        title,
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
        buttonsStyling: false,
        customClass: {
            confirmButton: 'rounded-md bg-rose-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-rose-700',
            cancelButton: 'rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50',
        },
    });

    if (result.isConfirmed) {
        form.submit();
    }
});

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-confirm-toggle]');

    if (!form) return;

    event.preventDefault();

    const result = await Swal.fire({
        title: form.dataset.confirmTitle,
        text: form.dataset.confirmText,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmButton || 'Lanjutkan',
        cancelButtonText: 'Batal',
        buttonsStyling: false,
        customClass: {
            confirmButton: 'rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700',
            cancelButton: 'rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50',
        },
    });

    if (result.isConfirmed) {
        form.submit();
    }
});

const flashSuccess = document.querySelector('[data-flash-success]');
const flashError = document.querySelector('[data-flash-error]');

const showToast = (element, icon, borderClass) => {
    if (!element) return;

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title: element.dataset.flashSuccess ?? element.dataset.flashError,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            popup: `rounded-md border bg-white text-slate-700 ${borderClass}`,
        },
    });
};

showToast(flashSuccess, 'success', 'border-emerald-200');
showToast(flashError, 'error', 'border-rose-200');

const datatables = document.querySelectorAll('table[data-datatable]');

if (datatables.length) {
    Promise.all([
        import('datatables.net-dt'),
        import('datatables.net-dt/css/dataTables.dataTables.css'),
    ]).then(([{ default: DataTable }]) => {
        datatables.forEach((table) => {
            new DataTable(table, {
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(difilter dari _MAX_ total data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya',
                    },
                },
            });
        });
    });
}
