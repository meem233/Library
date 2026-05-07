<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8fafc; color: #111827; }
        h1 { margin-bottom: 16px; }
        .wrap { display: grid; gap: 18px; max-width: 980px; }
        form { background: #fff; padding: 16px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: grid; gap: 10px; }
        .row { display: grid; gap: 8px; grid-template-columns: repeat(2, minmax(160px, 1fr)); }
        input, select, button { padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        button { cursor: pointer; border: none; background: #2563eb; color: #fff; }
        button.alt { background: #6b7280; }
        button.warn { background: #dc2626; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .actions { display: flex; gap: 8px; }
        #message { min-height: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Library Management System</h1>
        <form id="bookForm">
            <input type="hidden" id="bookId" name="id" value="">
            <div class="row">
                <input id="title" name="title" type="text" placeholder="Book title" required>
                <input id="author" name="author" type="text" placeholder="Author name" required>
            </div>
            <div class="row">
                <input id="category" name="category" type="text" placeholder="Category" required>
                <select id="status" name="status">
                    <option value="Available">Available</option>
                    <option value="Unavailable">Unavailable</option>
                </select>
            </div>
            <div class="actions">
                <button type="submit" id="saveBtn">Add Book</button>
                <button type="button" class="alt" id="resetBtn">Reset</button>
            </div>
            <div id="message"></div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookRows"></tbody>
        </table>
    </div>

    <script>
        const form = document.getElementById('bookForm');
        const bookId = document.getElementById('bookId');
        const titleInput = document.getElementById('title');
        const authorInput = document.getElementById('author');
        const categoryInput = document.getElementById('category');
        const statusInput = document.getElementById('status');
        const saveBtn = document.getElementById('saveBtn');
        const resetBtn = document.getElementById('resetBtn');
        const message = document.getElementById('message');
        const bookRows = document.getElementById('bookRows');

        function showMessage(text, ok = true) {
            message.textContent = text;
            message.style.color = ok ? '#047857' : '#b91c1c';
        }

        function resetForm() {
            form.reset();
            bookId.value = '';
            saveBtn.textContent = 'Add Book';
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        async function request(action, data = {}) {
            const payload = new URLSearchParams({ action, ...data });
            const response = await fetch('ajax/book_handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: payload.toString()
            });
            return response.json();
        }

        async function loadBooks() {
            const response = await request('list');
            if (!response.success) {
                showMessage(response.message || 'Unable to load books', false);
                return;
            }

            bookRows.innerHTML = response.data.map((book) => `
                <tr>
                    <td>${escapeHtml(book.id)}</td>
                    <td>${escapeHtml(book.title)}</td>
                    <td>${escapeHtml(book.author)}</td>
                    <td>${escapeHtml(book.category)}</td>
                    <td>${escapeHtml(book.status)}</td>
                    <td class="actions">
                        <button type="button" data-action="edit" data-id="${escapeHtml(book.id)}">Edit</button>
                        <button type="button" class="warn" data-action="delete" data-id="${escapeHtml(book.id)}">Delete</button>
                    </td>
                </tr>
            `).join('');
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const payload = {
                id: bookId.value,
                title: titleInput.value,
                author: authorInput.value,
                category: categoryInput.value,
                status: statusInput.value
            };

            const action = bookId.value ? 'update' : 'create';
            const response = await request(action, payload);

            if (!response.success) {
                showMessage(response.message || 'Request failed', false);
                return;
            }

            showMessage(response.message || 'Saved');
            resetForm();
            await loadBooks();
        });

        resetBtn.addEventListener('click', () => {
            resetForm();
            showMessage('');
        });

        bookRows.addEventListener('click', async (event) => {
            const target = event.target;
            if (!(target instanceof HTMLElement)) {
                return;
            }

            const action = target.getAttribute('data-action');
            const id = target.getAttribute('data-id');
            if (!action || !id) {
                return;
            }

            if (action === 'delete') {
                const response = await request('delete', { id });
                if (!response.success) {
                    showMessage(response.message || 'Delete failed', false);
                    return;
                }
                showMessage(response.message || 'Deleted');
                await loadBooks();
                return;
            }

            if (action === 'edit') {
                const row = target.closest('tr');
                if (!row) {
                    return;
                }

                bookId.value = id;
                titleInput.value = row.children[1].textContent || '';
                authorInput.value = row.children[2].textContent || '';
                categoryInput.value = row.children[3].textContent || '';
                statusInput.value = row.children[4].textContent || 'Available';
                saveBtn.textContent = 'Update Book';
                showMessage('Editing book #' + id);
            }
        });

        loadBooks();
    </script>
</body>
</html>
