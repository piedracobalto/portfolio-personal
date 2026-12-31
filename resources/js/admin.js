import TomSelect from 'tom-select';

function initTomSelect(root = document) {
    root.querySelectorAll('select[data-tom-select]').forEach((select) => {
        if (select.tomselect) {
            return;
        }

        new TomSelect(select, {
            create: false,
            maxItems: 1,
            allowEmptyOption: Boolean(select.querySelector('option[value=""]')),
            placeholder: select.dataset.placeholder || undefined,
        });
    });
}

const originalOptions = new WeakMap();

function filterDependent(controller, dependent) {
    if (!controller || !dependent) {
        return;
    }

    if (!originalOptions.has(dependent)) {
        originalOptions.set(dependent, Array.from(dependent.options).map((option) => option.cloneNode(true)));
    }

    const selected = dependent.value;
    const value = controller.value;
    const dataKey = dependent.dataset.filterKey || 'category';
    const filtered = originalOptions.get(dependent).filter((option) => {
        const optionValue = option.dataset[dataKey];

        return !optionValue || !value || optionValue === value;
    });

    if (dependent.tomselect) {
        dependent.tomselect.destroy();
    }

    dependent.innerHTML = '';
    filtered.forEach((option) => dependent.appendChild(option.cloneNode(true)));
    dependent.value = filtered.some((option) => option.value === selected) ? selected : (filtered[0]?.value ?? '');
    initTomSelect(dependent.parentElement || document);
}

function setupDependent(controllerSelector, dependentSelector) {
    document.querySelectorAll(controllerSelector).forEach((controller) => {
        const form = controller.closest('form') || document;
        const dependent = form.querySelector(dependentSelector) || document.querySelector(dependentSelector);

        if (!dependent) {
            return;
        }

        filterDependent(controller, dependent);
        controller.addEventListener('change', () => filterDependent(controller, dependent));
    });
}

document.addEventListener('DOMContentLoaded', () => {
    setupDependent('[data-filter-section]', '[data-section-options]');
    setupDependent('[data-filter-source]', '[data-source-options]');
    setupDependent('[data-filter-category]', '[data-category-options]');
    initTomSelect(document);
});

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
