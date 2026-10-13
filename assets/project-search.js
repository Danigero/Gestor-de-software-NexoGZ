const searchForm = document.querySelector('[data-project-search]');

document.querySelectorAll('[data-progress]').forEach((progressBar) => {
    progressBar.style.width = `${progressBar.dataset.progress}%`;
});

if (searchForm) {
    const searchInput = searchForm.querySelector('input[name="search"]');
    const projectTable = document.querySelector('#project-table tbody');
    const resultSummary = document.querySelector('#project-result-summary');
    const totalCount = document.querySelector('#project-total-count');
    const activeCount = document.querySelector('#project-active-count');
    const taskCount = document.querySelector('#project-task-count');
    const expenseCount = document.querySelector('#project-expense-count');
    let debounceTimer;
    let activeRequest;

    const filterProjects = async () => {
        activeRequest?.abort();
        activeRequest = new AbortController();

        const query = searchInput.value.trim();
        const url = new URL(searchForm.action, window.location.origin);
        if (query) {
            url.searchParams.set('search', query);
        }

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeRequest.signal,
            });
            if (!response.ok) {
                throw new Error(`Project search failed with status ${response.status}`);
            }

            const html = await response.text();
            const resultsPage = new DOMParser().parseFromString(html, 'text/html');
            const resultsBody = resultsPage.querySelector('#project-table tbody');
            if (!resultsBody) {
                throw new Error('Project search response did not contain the project list.');
            }

            projectTable.replaceChildren(...resultsBody.childNodes);
            const projects = projectTable.querySelectorAll('[data-project-status]');
            const activeProjects = [...projects].filter((row) => {
                const status = row.dataset.projectStatus?.toLowerCase();
                return ['en progreso', 'en desarrollo', 'activo', 'active', 'in progress'].includes(status);
            }).length;
            const registeredTasks = [...projects].reduce((total, row) => total + Number(row.dataset.projectTaskCount || 0), 0);
            const registeredExpenses = [...projects].reduce((total, row) => total + Number(row.dataset.projectExpenseCount || 0), 0);
            totalCount.textContent = String(projects.length);
            activeCount.textContent = String(activeProjects);
            taskCount.textContent = String(registeredTasks);
            expenseCount.textContent = String(registeredExpenses);
            resultSummary.textContent = query
                ? `${projects.length} resultado(s) para “${query}”.`
                : 'Proyectos y datos relacionados registrados en el sistema.';

            window.history.replaceState({}, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error(error);
                resultSummary.textContent = 'No se pudo actualizar la búsqueda. Intenta de nuevo.';
            }
        }
    };

    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        clearTimeout(debounceTimer);
        filterProjects();
    });

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(filterProjects, 180);
    });
}
