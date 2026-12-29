



class WorkoutListController {
    constructor(container) {
        this.container = container;
        this.items = Array.from(container.querySelectorAll('[data-workout-item]'));
        this.search = document.querySelector('[data-workout-search]');
        this.sort = document.querySelector('[data-workout-sort]');
        this.counter = document.querySelector('[data-workout-result-count]');
        this.emptyMessage = container.querySelector('[data-workout-empty]');
        this.items.forEach((item, index) => {
            item.dataset.originalPosition = String(index);
        });

        this.search.addEventListener('input', () => this.update());
        this.sort.addEventListener('change', () => this.update());
        this.update();
    }

    update() {
        const query = this.search.value.trim().toLocaleLowerCase();
        const visibleItems = this.items.filter((item) => {
            const name = item.querySelector('h3').textContent.toLocaleLowerCase();
            const matches = name.includes(query);
            item.hidden = !matches;
            return matches;
        });
        this.sortItems();
        this.counter.textContent = `${visibleItems.length} of ${this.items.length} workouts`;
        this.emptyMessage.hidden = visibleItems.length !== 0;
    }

    sortItems() {
        const sortMode = this.sort.value;
        const sortedItems = [...this.items].sort((first, second) => {
            const firstName = first.querySelector('h3').textContent.trim().toLocaleLowerCase();
            const secondName = second.querySelector('h3').textContent.trim().toLocaleLowerCase();
            const firstCount = Number(first.querySelector('[data-exercise-count]').dataset.exerciseCount);
            const secondCount = Number(second.querySelector('[data-exercise-count]').dataset.exerciseCount);

            if (sortMode === 'name-asc') return firstName.localeCompare(secondName);
            if (sortMode === 'name-desc') return secondName.localeCompare(firstName);
            if (sortMode === 'exercises-desc') return secondCount - firstCount;
            if (sortMode === 'exercises-asc') return firstCount - secondCount;
            return Number(first.dataset.originalPosition) - Number(second.dataset.originalPosition);
        });
        sortedItems.forEach((item) => this.container.insertBefore(item, this.emptyMessage));
    }
}

class ExercisePickerController {
    constructor(fieldset) {
        this.fieldset = fieldset;
        this.search = fieldset.querySelector('[data-exercise-search]');
        this.options = Array.from(fieldset.querySelectorAll('[data-exercise-option]'));
        this.selectionCount = fieldset.querySelector('[data-selection-count]');
        this.emptyMessage = fieldset.querySelector('[data-exercise-empty]');
        this.search.addEventListener('input', () => this.filterOptions());
        this.fieldset.addEventListener('change', (event) => {
            if (event.target.matches('input[type="checkbox"]')) this.updateSelectionCount();
        });
        this.updateSelectionCount();
    }

    filterOptions() {
        const query = this.search.value.trim().toLocaleLowerCase();
        let visibleCount = 0;
        this.options.forEach((option) => {
            const name = option.querySelector('[data-exercise-name]').textContent.toLocaleLowerCase();
            const matches = name.includes(query);
            option.hidden = !matches;
            if (matches) visibleCount += 1;
        });
        this.emptyMessage.hidden = visibleCount !== 0;
    }

    updateSelectionCount() {
        const selectedCount = this.options.filter((option) =>
            option.querySelector('input[type="checkbox"]').checked
        ).length;
        const noun = selectedCount === 1 ? 'exercise' : 'exercises';
        this.selectionCount.textContent = `${selectedCount} ${noun} selected`;
    }
}

document.querySelectorAll('[data-workout-list]').forEach((list) => {
    new WorkoutListController(list);
});

document.querySelectorAll('[data-exercise-picker]').forEach((picker) => {
    if (picker.querySelector('[data-exercise-search]')) {
        new ExercisePickerController(picker);
    }
});
