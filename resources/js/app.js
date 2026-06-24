import $ from 'jquery';
import 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';

import './issue-tracker';

window.$ = window.jQuery = $;

function debounce(fn, wait = 300) {
    let timeoutId;

    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), wait);
    };
}

document.addEventListener('DOMContentLoaded', () => {
    if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
        document.querySelectorAll('[data-datatable]').forEach((table) => {
            if (table.dataset.datatableInitialized === 'true') {
                return;
            }

            table.dataset.datatableInitialized = 'true';
            const isIssueTable = table.classList.contains('issue-table');
            const api = window.jQuery(table).DataTable({
                paging: isIssueTable,
                pageLength: 10,
                searching: isIssueTable,
                info: isIssueTable,
                ordering: true,
                dom: isIssueTable ? 'rtip' : 't',
                autoWidth: false,
            });

            if (isIssueTable) {
                const searchInput = document.querySelector('[data-issue-search]');
                const statusFilter = document.querySelector('[data-issue-status]');
                const priorityFilter = document.querySelector('[data-issue-priority]');
                const tagFilter = document.querySelector('[data-issue-tag]');

                const applyFilters = () => {
                    api.draw();
                };

                const debouncedSearch = debounce((value) => {
                    api.search(value).draw();
                }, 250);

                if (searchInput) {
                    searchInput.addEventListener('input', (event) => {
                        debouncedSearch(event.target.value);
                    });
                }

                if (statusFilter || priorityFilter || tagFilter) {
                    window.jQuery.fn.dataTable.ext.search.push((settings, data, dataIndex, rowData, counter) => {
                        if (settings.nTable !== table) {
                            return true;
                        }

                        const row = settings.aoData?.[dataIndex]?.nTr;
                        if (!row) {
                            return true;
                        }

                        const status = row.dataset.status || '';
                        const priority = row.dataset.priority || '';
                        const tagIds = row.dataset.tagIds ? row.dataset.tagIds.split(',') : [];

                        const selectedStatus = statusFilter?.value || '';
                        const selectedPriority = priorityFilter?.value || '';
                        const selectedTag = tagFilter?.value || '';

                        if (selectedStatus && status !== selectedStatus) {
                            return false;
                        }

                        if (selectedPriority && priority !== selectedPriority) {
                            return false;
                        }

                        if (selectedTag && !tagIds.includes(selectedTag)) {
                            return false;
                        }

                        return true;
                    });
                }

                [statusFilter, priorityFilter, tagFilter].filter(Boolean).forEach((filter) => {
                    filter.addEventListener('change', applyFilters);
                });
            }
        });
    }
});
