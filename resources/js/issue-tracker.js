const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

function setInnerHtmlIfExists(selector, html) {
    const el = document.querySelector(selector);
    if (el) {
        el.innerHTML = html;
    }
}

async function sendJson(url, method, body = null) {
    const response = await fetch(url, {
        method,
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: body ? JSON.stringify(body) : null,
    });

    const data = await response.json();

    if (!response.ok) {
        throw data;
    }

    return data;
}

document.addEventListener('click', async (event) => {
    const tagButton = event.target.closest('[data-tag-action]');

    if (tagButton) {
        event.preventDefault();

        const issueId = tagButton.dataset.issueId;
        const tagId = tagButton.dataset.tagId;
        const action = tagButton.dataset.tagAction;
        const url = tagButton.dataset.url;

        try {
            const data = await sendJson(url, action === 'attach' ? 'POST' : 'DELETE');
            setInnerHtmlIfExists('#attached-tags', data.attached_html);
            setInnerHtmlIfExists('#available-tags', data.available_html);
        } catch (error) {
            console.error(error);
        }
    }

    const paginationLink = event.target.closest('[data-comments-page]');

    if (paginationLink) {
        event.preventDefault();
        loadComments(paginationLink.dataset.commentsUrl);
    }
});

async function loadComments(url) {
    const container = document.querySelector('#comments-list');
    if (!container || !url) {
        return;
    }

    container.dataset.loading = 'true';

    const response = await fetch(url, {
        headers: {
            'Accept': 'application/json',
        },
    });
    const data = await response.json();

    container.innerHTML = data.html;
    container.dataset.loading = 'false';
}

async function submitComment(form) {
    const url = form.action;
    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());
    const errorsContainer = form.querySelector('[data-comment-errors]');

    errorsContainer.innerHTML = '';

    try {
        const data = await sendJson(url, 'POST', payload);
        const list = document.querySelector('#comments-list');
        if (list) {
            list.insertAdjacentHTML('afterbegin', data.html);
        }
        form.reset();
    } catch (error) {
        const messages = Object.values(error.errors ?? {}).flat();
        errorsContainer.innerHTML = messages.map((message) => `<p class="text-sm text-red-600">${message}</p>`).join('');
    }
}

document.addEventListener('submit', (event) => {
    const form = event.target.closest('[data-comment-form]');

    if (form) {
        event.preventDefault();
        submitComment(form);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const commentsContainer = document.querySelector('[data-comments-url]');

    if (commentsContainer) {
        loadComments(commentsContainer.dataset.commentsUrl);
    }
});
