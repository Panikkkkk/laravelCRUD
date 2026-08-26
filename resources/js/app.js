import './bootstrap';

const passwordToggle = document.querySelector('[data-password-toggle]');

passwordToggle?.addEventListener('click', () => {
    const passwordInput = document.querySelector('#password');
    const shouldShow = passwordInput?.type === 'password';

    if (!passwordInput) return;

    passwordInput.type = shouldShow ? 'text' : 'password';
    passwordToggle.textContent = shouldShow ? 'Hide' : 'Show';
    passwordToggle.setAttribute('aria-label', `${shouldShow ? 'Hide' : 'Show'} password`);
});

const customerPage = document.querySelector('[data-customers-page]');

if (customerPage) {
    const customerForm = customerPage.querySelector('[data-customer-form]');
    const customerRows = customerPage.querySelector('[data-customer-rows]');
    const formMessage = customerPage.querySelector('[data-form-message]');
    const submitButton = customerPage.querySelector('[data-submit-customer]');
    const submitLabel = customerPage.querySelector('[data-submit-label]');
    const cancelEdit = customerPage.querySelector('[data-cancel-edit]');
    const recordCount = customerPage.querySelector('[data-record-count]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const customersUrl = customerPage.dataset.customersUrl;
    let editingId = null;

    const escapeHtml = (value) => String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const updateRecordCount = () => {
        const count = customerRows.querySelectorAll('[data-customer-row]').length;
        recordCount.textContent = `${count} ${count === 1 ? 'customer' : 'customers'}`;
    };

    const setMessage = (message = '', type = '') => {
        formMessage.textContent = message;
        formMessage.className = `form-message ${type}`;
    };

    const rowTemplate = (customer) => `
        <tr id="customer-row-${customer.id}" data-customer-row data-id="${customer.id}" data-first-name="${escapeHtml(customer.first_name)}" data-last-name="${escapeHtml(customer.last_name)}" data-phone-number="${escapeHtml(customer.phone_number)}" data-email="${escapeHtml(customer.email)}">
            <td><span class="customer-name">${escapeHtml(customer.first_name)} ${escapeHtml(customer.last_name)}</span></td>
            <td>${escapeHtml(customer.phone_number)}</td>
            <td>${escapeHtml(customer.email)}</td>
            <td class="row-actions">
                <button type="button" class="table-action edit-action" data-edit-customer>Edit</button>
                <button type="button" class="table-action delete-action" data-delete-customer>Delete</button>
            </td>
        </tr>`;

    const setEditMode = (customer) => {
        editingId = customer.id;
        customerForm.elements.first_name.value = customer.first_name;
        customerForm.elements.last_name.value = customer.last_name;
        customerForm.elements.phone_number.value = formatLocalPhone(customer.phone_number);
        customerForm.elements.email.value = customer.email;
        submitLabel.textContent = 'Save changes';
        submitButton.querySelector('svg').innerHTML = '<path d="m5 12 4 4L19 6"/>';
        cancelEdit.classList.remove('hidden');
        customerPage.querySelector('#customer-form-title').textContent = 'Edit customer info';
        setMessage('You are editing this customer record.', 'success');
        customerForm.elements.first_name.focus();
        customerForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    const resetForm = () => {
        editingId = null;
        customerForm.reset();
        submitLabel.textContent = 'Add customer';
        submitButton.querySelector('svg').innerHTML = '<path d="M12 5v14M5 12h14"/>';
        cancelEdit.classList.add('hidden');
        customerPage.querySelector('#customer-form-title').textContent = 'Add customer info';
    };

    const getErrorMessage = (data) => {
        if (data.errors) {
            return Object.values(data.errors).flat()[0];
        }

        return data.message || 'Something went wrong. Please try again.';
    };

    const phoneWithoutPrefix = (phone) => String(phone).replace(/\D/g, '').replace(/^63/, '');

    const formatLocalPhone = (phone) => {
        const digits = phoneWithoutPrefix(phone).slice(0, 10);

        if (digits && !digits.startsWith('9')) {
            return '';
        }

        return [digits.slice(0, 3), digits.slice(3, 6), digits.slice(6, 10)]
            .filter(Boolean)
            .join(' ');
    };

    const normalizedPhone = (phone) => {
        const digits = phoneWithoutPrefix(phone);

        return `+63 ${digits.slice(0, 3)} ${digits.slice(3, 6)} ${digits.slice(6, 10)}`;
    };

    const cleanName = (value) => value
        .replace(/[^\p{L} -]/gu, '')
        .replace(/\s+/g, ' ')
        .replace(/^\s+/, '');

    customerForm.querySelectorAll('input[name="first_name"], input[name="last_name"]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = cleanName(input.value);
        });
    });

    customerForm.elements.phone_number.addEventListener('input', (event) => {
        const input = event.currentTarget;
        const rawDigits = String(input.value).replace(/\D/g, '');

        input.value = formatLocalPhone(rawDigits);

        if (rawDigits && !rawDigits.startsWith('9')) {
            setMessage('Philippine mobile numbers must start with 9.', 'error');
        } else if (formMessage.classList.contains('error')) {
            setMessage('');
        }
    });

    customerForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        setMessage('');
        submitButton.disabled = true;
        submitLabel.textContent = editingId ? 'Saving...' : 'Adding...';

        const formData = Object.fromEntries(new FormData(customerForm).entries());
        formData.phone_number = normalizedPhone(formData.phone_number);
        const url = editingId ? `${customersUrl}/${editingId}` : customersUrl;

        try {
            const response = await fetch(url, {
                method: editingId ? 'PUT' : 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(formData),
            });
            const data = await response.json();

            if (!response.ok) throw new Error(getErrorMessage(data));

            const existingRow = editingId && document.querySelector(`#customer-row-${editingId}`);

            if (existingRow) {
                existingRow.outerHTML = rowTemplate(data.customer);
            } else {
                customerRows.querySelector('[data-empty-row]')?.remove();
                customerRows.insertAdjacentHTML('afterbegin', rowTemplate(data.customer));
            }

            updateRecordCount();
            resetForm();
            setMessage(data.message, 'success');
        } catch (error) {
            submitLabel.textContent = editingId ? 'Save changes' : 'Add customer';
            setMessage(error.message, 'error');
        } finally {
            submitButton.disabled = false;
        }
    });

    cancelEdit.addEventListener('click', () => {
        resetForm();
        setMessage('');
    });

    customerRows.addEventListener('click', async (event) => {
        const row = event.target.closest('[data-customer-row]');
        if (!row) return;

        if (event.target.closest('[data-edit-customer]')) {
            setEditMode({
                id: row.dataset.id,
                first_name: row.dataset.firstName,
                last_name: row.dataset.lastName,
                phone_number: row.dataset.phoneNumber,
                email: row.dataset.email,
            });
            return;
        }

        if (event.target.closest('[data-delete-customer]')) {
            if (!window.confirm(`Delete ${row.dataset.firstName} ${row.dataset.lastName}?`)) return;

            const deleteButton = event.target.closest('[data-delete-customer]');
            deleteButton.disabled = true;

            try {
                const response = await fetch(`${customersUrl}/${row.dataset.id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                const data = await response.json();

                if (!response.ok) throw new Error(getErrorMessage(data));

                row.remove();
                if (!customerRows.querySelector('[data-customer-row]')) {
                    customerRows.insertAdjacentHTML('beforeend', '<tr data-empty-row><td colspan="4" class="empty-table">No customers yet. Add your first customer above.</td></tr>');
                }
                updateRecordCount();
                setMessage(data.message, 'success');
            } catch (error) {
                deleteButton.disabled = false;
                setMessage(error.message, 'error');
            }
        }
    });
}
