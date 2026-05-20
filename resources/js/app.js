import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
Alpine.plugin(collapse);
Alpine.start();

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 4000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const flash = document.querySelector('[data-flash]');
    if (flash) {
        Toast.fire({
            icon: flash.dataset.flash,
            title: flash.dataset.message,
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: form.dataset.confirm,
                text: form.dataset.text || 'Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
            }).then(result => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll('[data-validate]').forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            form.querySelectorAll('[required]').forEach(field => {
                const errorEl = field.parentElement.querySelector('.field-error');
                if (errorEl) errorEl.remove();
                field.classList.remove('border-red-500', 'ring-red-500/20');
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('border-red-500', 'ring-red-500/20');
                    const error = document.createElement('p');
                    error.className = 'field-error text-red-500 text-xs mt-1';
                    const label = form.querySelector(`label[for="${field.id}"]`);
                    error.textContent = `El campo ${label ? label.textContent.replace('*', '').trim() : 'es obligatorio'} es obligatorio.`;
                    field.parentElement.appendChild(error);
                }
                if (field.type === 'email' && field.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
                    valid = false;
                    field.classList.add('border-red-500', 'ring-red-500/20');
                    const error = document.createElement('p');
                    error.className = 'field-error text-red-500 text-xs mt-1';
                    error.textContent = 'El correo electrónico no es válido.';
                    field.parentElement.appendChild(error);
                }
            });
            if (!valid) e.preventDefault();
        });
    });

    document.querySelectorAll('[data-toast]').forEach(el => {
        Toast.fire({
            icon: el.dataset.toast,
            title: el.textContent,
        });
    });
});

window.Toast = Toast;
window.Swal = Swal;
