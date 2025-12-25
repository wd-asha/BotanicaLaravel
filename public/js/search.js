/* Поиск в header */
document.getElementById('searchForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const category = document.getElementById('selectCategory').value;
    const keyword  = document.getElementById('searchCategory').value;
    const results  = document.getElementById('searchResults');

    if (!keyword.trim()) {
        results.innerHTML = '';
        return;
    }

    fetch("{{ route('search.ajax') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            category: category,
            keyword: keyword
        })
    })
        .then(response => response.json())
        .then(data => {
            results.innerHTML = '';

            if (data.length === 0) {
                results.innerHTML = '<div class="search-empty">Nothing found</div>';
                return;
            }

            data.forEach(item => {
                results.innerHTML += `<a href="/product/${item.id}" class="search-item">${item.name}</a>`;
            });
        });
});
