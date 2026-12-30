// localStorage can be unavailable, so wrap it
const store = {
    get(key) { try { return localStorage.getItem(key); } catch { return null; } },
    set(key, value) { try { localStorage.setItem(key, value); } catch {} },
};

// 1. Dark / light mode (DOM + events + Web Storage)
if (store.get('theme') === 'dark') document.body.classList.add('dark');
document.getElementById('themeToggle').addEventListener('click', () => {
    const dark = document.body.classList.toggle('dark');
    store.set('theme', dark ? 'dark' : 'light');
});

// 2. Confirm before delete
document.querySelectorAll('.delete-form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm('Delete this student?')) event.preventDefault();
    });
});

// 3. Custom validation and draft saving on the form
const form = document.getElementById('studentForm');
if (form) {
    const key = form.dataset.draft; // empty on the edit page
    const fields = ['roll_no', 'name', 'email', 'branch', 'semester', 'marks'];

    if (key) {
        const draft = JSON.parse(store.get(key) || '{}');
        fields.forEach((f) => { if (!form.elements[f].value && draft[f]) form.elements[f].value = draft[f]; });
        form.addEventListener('input', () => {
            const data = Object.fromEntries(fields.map((f) => [f, form.elements[f].value]));
            store.set(key, JSON.stringify(data));
        });
    }

    form.addEventListener('submit', (event) => {
        const error = document.getElementById('jsError');
        if (!/^[A-Za-z .]+$/.test(form.elements.name.value.trim())) {
            event.preventDefault();
            error.textContent = 'Name can contain only letters, spaces and dots.';
        } else if (key) {
            store.set(key, '{}');
        }
    });
}

// 4. Fetch JSON and show it (Promises / async-await)
async function loadStats() {
    const box = document.getElementById('stats');
    if (!box) return;
    try {
        const response = await fetch(box.dataset.url);
        if (!response.ok) throw new Error('Request failed');
        const students = await response.json(); // sorted by marks, highest first
        const total = students.length;
        const sum = students.reduce((acc, s) => acc + Number(s.marks), 0);
        document.getElementById('total').textContent = total;
        document.getElementById('average').textContent = total ? (sum / total).toFixed(1) : '-';
        document.getElementById('topper').textContent = total ? students[0].name : '-';
    } catch {
        box.textContent = 'Could not load data.';
    }
}
loadStats();
