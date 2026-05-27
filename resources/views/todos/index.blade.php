{{-- resources/views/todos/index.blade.php --}}
@extends('layouts.todo')

@section('title', 'My Todos')

{{-- ── Extra CSS ─────────────────────────────────────────────────────────── --}}
@push('styles')
    <link rel="stylesheet"
          href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet"
          href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
@endpush

@section('content')
<div class="container py-4">

    {{-- Page header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">My Todos</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#todoModal"
                id="btn-create">
            + New Todo
        </button>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- DataTable --}}
    {{-- $dataTable->table() prints <table id="todo-table" …> --}}
    {{ $dataTable->table(['class' => 'table table-bordered table-hover w-100']) }}

</div>

{{-- ── Create / Edit Modal ─────────────────────────────────────────────── --}}
<div class="modal fade" id="todoModal" tabindex="-1" aria-labelledby="todoModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="todoModalLabel">New Todo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="form-errors" class="alert alert-danger d-none"></div>

                <form id="todo-form" novalidate>
                    <div class="mb-3">
                        <label for="inp-title" class="form-label">
                            Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="inp-title" name="title" class="form-control"
                               placeholder="What needs doing?">
                    </div>
                    <div class="mb-3">
                        <label for="inp-description" class="form-label">Description</label>
                        <textarea id="inp-description" name="description" class="form-control" rows="3"
                                  placeholder="Optional details…"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="inp-completed" name="completed" value="1">
                        <label class="form-check-label" for="inp-completed">Mark as completed</label>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="todo-form" class="btn btn-primary" id="btn-save">Save</button>
            </div>

        </div>
    </div>
</div>
@endsection

{{-- ── Scripts ──────────────────────────────────────────────────────────── --}}
@push('scripts')
    {{-- Yajra scripts() injects the DataTable initialisation JS --}}
    {!! $dataTable->scripts() !!}

    <script>
    window.addEventListener('DOMContentLoaded', () => {
        // ── State ──────────────────────────────────────────────────────────
        let editingId = null;   // null = create mode, number = edit mode

        const modal      = new bootstrap.Modal(document.getElementById('todoModal'));
        const modalLabel = document.getElementById('todoModalLabel');
        const inpTitle   = document.getElementById('inp-title');
        const inpDesc    = document.getElementById('inp-description');
        const inpDone    = document.getElementById('inp-completed');
        const form       = document.getElementById('todo-form');
        const errBox     = document.getElementById('form-errors');

        const getTable = () => window.LaravelDataTables?.['todo-table']; // Yajra exposes this

        // ── Helpers ────────────────────────────────────────────────────────
        const csrfToken = () =>
            document.querySelector('meta[name="csrf-token"]').content;

        function showErrors(messages) {
            errBox.innerHTML = messages.map(m => `<div>${m}</div>`).join('');
            errBox.classList.remove('d-none');
        }
        function clearErrors() {
            errBox.innerHTML = '';
            errBox.classList.add('d-none');
        }
        function resetModal() {
            editingId = null;
            modalLabel.textContent = 'New Todo';
            inpTitle.value   = '';
            inpDesc.value    = '';
            inpDone.checked  = false;
            clearErrors();
        }

        // ── Open modal in CREATE mode ──────────────────────────────────────
        document.getElementById('btn-create').addEventListener('click', resetModal);

        // ── Open modal in EDIT mode (delegated — rows are re-rendered by DT) ─
        document.addEventListener('click', e => {
            const btn = e.target.closest('.btn-edit');
            if (!btn) return;

            editingId        = btn.dataset.id;
            modalLabel.textContent = 'Edit Todo';
            inpTitle.value   = btn.dataset.title;
            inpDesc.value    = btn.dataset.desc;
            inpDone.checked  = btn.dataset.done === '1';
            clearErrors();
            modal.show();
        });

        // ── Save (Create or Update) ────────────────────────────────────────
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            clearErrors();

            // If JsValidation / jQuery Validation is present, honour its result
            if (typeof window.jQuery !== 'undefined' && typeof window.jQuery.fn !== 'undefined') {
                const $form = window.jQuery(form);
                if (typeof $form.valid === 'function' && !$form.valid()) {
                    return;
                }
            }

            const payload = {
                title:       inpTitle.value.trim(),
                description: inpDesc.value.trim() || null,
                completed:   inpDone.checked,
            };

            const url    = editingId ? `/todos/${editingId}` : '/todos';
            const method = editingId ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept':       'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                if (!res.ok) {
                    const err = await res.json();
                    // Laravel validation returns errors.field arrays
                    const msgs = err.errors
                        ? Object.values(err.errors).flat()
                        : [err.message ?? 'Something went wrong.'];
                    return showErrors(msgs);
                }

                modal.hide();
                resetModal();
                getTable()?.ajax?.reload?.(null, false); // reload without resetting pagination
            } catch {
                showErrors(['Network error. Please try again.']);
            }
        });

        // ── Delete (delegated) ─────────────────────────────────────────────
        document.addEventListener('click', async e => {
            const btn = e.target.closest('.btn-delete');
            if (!btn) return;
            if (!confirm('Delete this todo?')) return;

            try {
                const res = await fetch(`/todos/${btn.dataset.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept':       'application/json',
                    },
                });
                if (res.ok) getTable()?.ajax?.reload?.(null, false);
            } catch {
                alert('Delete failed. Please try again.');
            }
        });
    });
    </script>

    @php
        use Proengsoft\JsValidation\Facades\JsValidatorFacade as JsValidator;
    @endphp
    {!! JsValidator::formRequest('App\Http\Requests\TodoRequest', '#todo-form') !!}
@endpush