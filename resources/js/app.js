const rupiah = (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value) || 0);

const formatTanggal = (value) => {
    if (!value) {
        return '-';
    }

    const date = new Date(value + 'T00:00:00');

    if (Number.isNaN(date.getTime())) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(date);
};

const openModal = (modal) => {
    if (!modal) {
        return;
    }

    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
};

const closeModal = (modal) => {
    if (!modal) {
        return;
    }

    modal.classList.add('hidden');

    if (!document.querySelector('.modal-root:not(.hidden)')) {
        document.body.classList.remove('overflow-hidden');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');

    navToggle?.addEventListener('click', () => {
        const isOpen = !navMenu?.classList.contains('hidden');
        navMenu?.classList.toggle('hidden', isOpen);
        navToggle.setAttribute('aria-expanded', String(!isOpen));
    });

    navMenu?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => navMenu.classList.add('hidden'));
    });

    const sidebar = document.querySelector('[data-sidebar]');
    const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');

    const setSidebar = (isOpen) => {
        if (!sidebar || !sidebarOverlay) {
            return;
        }

        sidebar.classList.toggle('-translate-x-full', !isOpen);
        sidebarOverlay.classList.toggle('hidden', !isOpen);
        document.body.classList.toggle('overflow-hidden', isOpen);
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isClosed = sidebar?.classList.contains('-translate-x-full');
            setSidebar(Boolean(isClosed));
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', () => setSidebar(false));
    });

    sidebarOverlay?.addEventListener('click', () => setSidebar(false));

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            sidebarOverlay?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });

    document.querySelectorAll('[data-flash]').forEach((flash) => {
        const dismiss = () => {
            flash.classList.add('opacity-0', '-translate-y-2');
            window.setTimeout(() => flash.remove(), 250);
        };

        flash.querySelector('[data-flash-close]')?.addEventListener('click', dismiss);

        if (flash.dataset.flashAuto === 'true') {
            window.setTimeout(dismiss, 6500);
        }
    });

    document.querySelectorAll('[data-uppercase]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.toUpperCase();
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const text = button.dataset.copy;
            const original = button.innerHTML;

            try {
                await navigator.clipboard.writeText(text);
                button.textContent = 'Tersalin!';

                window.setTimeout(() => {
                    button.innerHTML = original;
                }, 1800);
            } catch {
                button.textContent = 'Gagal menyalin';
            }
        });
    });

    document.querySelectorAll('[data-file-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            const preview = document.getElementById(input.dataset.preview ?? '');
            const fileName = document.getElementById(input.dataset.fileName ?? '');

            if (!file) {
                return;
            }

            if (preview) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            }

            if (fileName) {
                fileName.textContent = file.name;
            }
        });
    });

    const bookingForm = document.getElementById('booking-form');

    if (bookingForm) {
        const hargaPerHari = Number(bookingForm.dataset.harga);
        const biayaAntar = Number(bookingForm.dataset.biayaAntar);
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');
        const opsiAntar = document.getElementById('opsi_antar');
        const durasiInput = document.getElementById('durasi_hari');
        const totalInput = document.getElementById('total_harga');

        const hitungSewa = () => {
            const mulai = new Date(`${tanggalMulai?.value}T00:00:00`);
            const selesai = new Date(`${tanggalSelesai?.value}T00:00:00`);

            let durasi = 0;

            if (!Number.isNaN(mulai.getTime()) && !Number.isNaN(selesai.getTime()) && selesai >= mulai) {
                durasi = Math.round((selesai - mulai) / 86400000) + 1;
            }

            const subtotal = hargaPerHari * durasi;
            const antar = opsiAntar?.checked ? biayaAntar : 0;
            const total = subtotal + antar;

            const durasiLabel = document.getElementById('summary-durasi');
            const subtotalLabel = document.getElementById('summary-subtotal');
            const antarLabel = document.getElementById('summary-antar');
            const totalLabel = document.getElementById('summary-total');
            const tanggalLabel = document.getElementById('summary-tanggal');

            if (durasiLabel) {
                durasiLabel.textContent = durasi > 0 ? `${durasi} hari` : '-';
            }

            if (subtotalLabel) {
                subtotalLabel.textContent = rupiah(subtotal);
            }

            if (antarLabel) {
                antarLabel.textContent = antar > 0 ? rupiah(antar) : 'Gratis';
            }

            if (totalLabel) {
                totalLabel.textContent = rupiah(total);
            }

            if (tanggalLabel) {
                tanggalLabel.textContent = tanggalMulai?.value && tanggalSelesai?.value
                    ? `${formatTanggal(tanggalMulai.value)} - ${formatTanggal(tanggalSelesai.value)}`
                    : 'Belum dipilih';
            }

            if (durasiInput) {
                durasiInput.value = durasi;
            }

            if (totalInput) {
                totalInput.value = total;
            }
        };

        tanggalMulai?.addEventListener('change', () => {
            if (tanggalSelesai && tanggalMulai.value) {
                tanggalSelesai.min = tanggalMulai.value;

                if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
                    tanggalSelesai.value = tanggalMulai.value;
                }
            }

            hitungSewa();
        });

        tanggalSelesai?.addEventListener('change', hitungSewa);
        opsiAntar?.addEventListener('change', hitungSewa);
        hitungSewa();
    }

    document.querySelectorAll('[data-booking-detail]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById('booking-detail-modal');

            if (!modal) {
                return;
            }

            modal.querySelectorAll('[data-detail]').forEach((element) => {
                const key = element.dataset.detail;
                const value = button.dataset[key] ?? '-';
                element.textContent = value;
            });

            const statusBadge = modal.querySelector('[data-detail-status-badge]');
            const statusLabel = button.dataset.statusLabel ?? '';

            if (statusBadge) {
                const styles = {
                    pending: 'bg-amber-50 text-amber-700 ring-amber-200',
                    disetujui: 'bg-sky-50 text-sky-700 ring-sky-200',
                    berjalan: 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                    selesai: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                    ditolak: 'bg-red-50 text-red-700 ring-red-200',
                };

                statusBadge.className = `badge ring-1 ${styles[button.dataset.status] ?? 'bg-slate-100 text-slate-600 ring-slate-200'}`;
                statusBadge.textContent = statusLabel;
            }

            const ktp = modal.querySelector('[data-detail-ktp]');
            const sim = modal.querySelector('[data-detail-sim]');
            const ktpLink = modal.querySelector('[data-detail-ktp-link]');
            const simLink = modal.querySelector('[data-detail-sim-link]');

            if (ktp) {
                ktp.src = button.dataset.ktp ?? '';
            }

            if (sim) {
                sim.src = button.dataset.sim ?? '';
            }

            if (ktpLink) {
                ktpLink.href = button.dataset.ktp ?? '#';
            }

            if (simLink) {
                simLink.href = button.dataset.sim ?? '#';
            }

            openModal(modal);
        });
    });

    document.querySelectorAll('[data-complete-booking]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById('complete-booking-modal');
            const form = document.getElementById('complete-booking-form');
            const total = Number(button.dataset.total) || 0;
            const dendaInput = document.getElementById('denda_keterlambatan');
            const totalLabel = document.getElementById('complete-total');
            const lateLabel = document.getElementById('complete-late');

            if (!modal || !form) {
                return;
            }

            form.action = button.dataset.action ?? '';
            document.getElementById('complete-kode').textContent = button.dataset.kode ?? '-';
            document.getElementById('complete-base-total').textContent = rupiah(total);

            if (dendaInput) {
                dendaInput.value = 0;
            }

            if (totalLabel) {
                totalLabel.textContent = rupiah(total);
            }

            if (lateLabel) {
                const endDate = new Date(`${button.dataset.endDate}T00:00:00`);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                const lateDays = Number.isNaN(endDate.getTime())
                    ? 0
                    : Math.max(0, Math.round((today - endDate) / 86400000));

                if (lateDays > 0) {
                    lateLabel.textContent = `Penyewa terlambat ${lateDays} hari dari jadwal pengembalian.`;
                    lateLabel.className = 'rounded-xl bg-amber-50 px-4 py-3 text-sm font-medium text-amber-700';
                } else {
                    lateLabel.textContent = 'Masa sewa masih sesuai jadwal. Isi denda 0 jika tidak ada keterlambatan.';
                    lateLabel.className = 'rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700';
                }
            }

            const updateTotal = () => {
                if (totalLabel) {
                    totalLabel.textContent = rupiah(total + (Number(dendaInput?.value) || 0));
                }
            };

            dendaInput?.addEventListener('input', updateTotal);

            modal.querySelectorAll('[data-denda-value]').forEach((quickButton) => {
                quickButton.onclick = () => {
                    if (dendaInput) {
                        dendaInput.value = quickButton.dataset.dendaValue;
                        updateTotal();
                    }
                };
            });

            openModal(modal);
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', () => closeModal(button.closest('.modal-root')));
    });

    document.querySelectorAll('.modal-root').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-root:not(.hidden)').forEach(closeModal);
        }
    });
});
