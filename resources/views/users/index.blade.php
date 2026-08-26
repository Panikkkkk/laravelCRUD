@extends('layouts.app', ['title' => 'Customer information'])

@section('content')
<main class="dashboard-shell customer-page" data-customers-page data-customers-url="{{ url('/customers') }}">
    <header class="dashboard-header">
        <a href="{{ route('users.index') }}" class="dashboard-brand">
            <img src="{{ asset('images/lk-logo.svg') }}" alt="L&amp;K Industries Philippines, Inc." class="dashboard-logo">
        </a>
        <div class="dashboard-actions">
            <span class="welcome-user">Hello, <strong>{{ session('admin_username', 'Admin') }}</strong></span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-button">Log out</button>
            </form>
        </div>
    </header>

    <section class="dashboard-main customer-main">
        <div class="dashboard-intro customer-intro">
            <div>
                <p class="eyebrow">Administration / Customers</p>
                <h1>Customer information</h1>
                <p class="intro">Keep your customer details organized in one place. Add a record below and it will appear in the table instantly.</p>
            </div>
            <div class="admin-badge"><span class="status-dot"></span> Admin session active</div>
        </div>

        <section class="customer-form-card" aria-labelledby="customer-form-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">New record</p>
                    <h2 id="customer-form-title">Add customer info</h2>
                </div>
                <span class="required-note">All fields are required</span>
            </div>

            <div class="form-message" data-form-message role="status" aria-live="polite"></div>

            <form id="customer-form" class="customer-form" data-customer-form>
                <div class="customer-fields">
                    <div class="field-group">
                        <label for="first_name">First name</label>
                        <input id="first_name" name="first_name" type="text" placeholder="e.g. Juan" pattern="[A-Za-z]+(?:[ -][A-Za-z]+)* ?" title="Use letters, spaces, and hyphens only" maxlength="100" required>
                    </div>
                    <div class="field-group">
                        <label for="last_name">Last name</label>
                        <input id="last_name" name="last_name" type="text" placeholder="e.g. DelaCruz" pattern="[A-Za-z]+(?:[ -][A-Za-z]+)* ?" title="Use letters, spaces, and hyphens only" maxlength="100" required>
                    </div>
                    <div class="field-group">
                        <label for="phone_number">Phone number</label>
                        <div class="phone-input-wrap">
                            <span class="phone-prefix" aria-hidden="true">+63</span>
                            <input id="phone_number" name="phone_number" type="tel" inputmode="numeric" placeholder="934 123 1231" pattern="^9\d{2} \d{3} \d{4}$" title="Enter exactly 10 digits starting with 9, e.g. 934 123 1231" maxlength="12" required>
                        </div>
                    </div>
                    <div class="field-group">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" placeholder="customer@example.com" maxlength="255" required>
                    </div>
                </div>
                <div class="customer-form-actions">
                    <button type="button" class="secondary-button hidden" data-cancel-edit>Cancel edit</button>
                    <button type="submit" class="primary-button customer-submit" data-submit-customer>
                        <span data-submit-label>Add customer</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    </button>
                </div>
            </form>
        </section>

        <section class="customer-table-card" aria-labelledby="customer-table-title">
            <div class="table-heading">
                <div>
                    <p class="eyebrow">Saved records</p>
                    <h2 id="customer-table-title">Customer list</h2>
                </div>
                <span class="record-count" data-record-count>{{ $customers->count() }} {{ $customers->count() === 1 ? 'customer' : 'customers' }}</span>
            </div>

            <div class="table-scroll">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th scope="col">Customer</th>
                            <th scope="col">Phone number</th>
                            <th scope="col">Email address</th>
                            <th scope="col" class="actions-column"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody data-customer-rows>
                        @forelse ($customers as $customer)
                            <tr id="customer-row-{{ $customer->id }}" data-customer-row data-id="{{ $customer->id }}" data-first-name="{{ $customer->first_name }}" data-last-name="{{ $customer->last_name }}" data-phone-number="{{ $customer->phone_number }}" data-email="{{ $customer->email }}">
                                <td><span class="customer-name">{{ $customer->first_name }} {{ $customer->last_name }}</span></td>
                                <td>{{ $customer->phone_number }}</td>
                                <td>{{ $customer->email }}</td>
                                <td class="row-actions">
                                    <button type="button" class="table-action edit-action" data-edit-customer>Edit</button>
                                    <button type="button" class="table-action delete-action" data-delete-customer>Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr data-empty-row>
                                <td colspan="4" class="empty-table">No customers yet. Add your first customer above.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</main>
@endsection
