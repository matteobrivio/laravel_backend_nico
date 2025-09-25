import toastr from 'toastr';
import 'toastr/build/toastr.min.css';

window.toastr = toastr;

document.addEventListener('DOMContentLoaded', () => {
    const toastData = document.getElementById('toast-data');
    if (!toastData) return;

    const status = toastData.dataset.status;
    const error = toastData.dataset.error;

    if (status) toastr.success(status);
    if (error) toastr.error(error);
});

document.addEventListener('DOMContentLoaded', () => {
    // messaggi flash
    const toastData = document.getElementById('toast-data');
    if (toastData) {
        const status = toastData.dataset.status;
        const error = toastData.dataset.error;

        if (status) toastr.success(status);
        if (error) toastr.error(error);
    }

    // errori di validazione/login
    const toastErrors = document.getElementById('toast-errors');
    if (toastErrors) {
        const errors = JSON.parse(toastErrors.dataset.errors);
        errors.forEach(err => toastr.error(err));
    }
});

