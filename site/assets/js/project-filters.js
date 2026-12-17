const projectList = document.querySelector('[data-project-list]');

if (projectList) {
    const cards = Array.from(projectList.querySelectorAll('[data-project-card]'));
    const filters = Array.from(document.querySelectorAll('[data-project-filter]'));
    const status = document.querySelector('[data-project-filter-status]');
    const emptyState = document.querySelector('[data-project-empty]');

    const updateProjects = () => {
        const selectedCategories = new Set(
            filters
                .filter((filter) => filter.dataset.projectFilter === 'category' && filter.checked)
                .map((filter) => filter.value)
        );
        const selectedDates = new Set(
            filters
                .filter((filter) => filter.dataset.projectFilter === 'date' && filter.checked)
                .map((filter) => filter.value)
        );
        let visibleCount = 0;

        cards.forEach((card) => {
            const isVisible = selectedCategories.has(card.dataset.category) && selectedDates.has(card.dataset.date);
            card.hidden = !isVisible;
            if (isVisible) {
                visibleCount += 1;
            }
        });

        status.textContent = `${visibleCount} ${visibleCount === 1 ? 'project' : 'projects'} shown`;
        emptyState.hidden = visibleCount > 0;
    };

    filters.forEach((filter) => filter.addEventListener('change', updateProjects));
    updateProjects();
}
