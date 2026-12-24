import './bootstrap';

// Модальное окно подтверждения опасных действий (удаление кейса, отмена сделки и т. д.)
const confirmModal = document.getElementById('confirm-modal');
let pendingForm = null;

function openConfirmModal(message, form) {
    if (!confirmModal) {
        if (window.confirm(message)) {
            form.submit();
        }
        return;
    }

    pendingForm = form;
    const textEl = confirmModal.querySelector('[data-confirm-message]');
    if (textEl) {
        textEl.textContent = message;
    }

    confirmModal.hidden = false;
    confirmModal.setAttribute('aria-hidden', 'false');
    confirmModal.querySelector('[data-confirm-accept]')?.focus();
}

function closeConfirmModal() {
    if (!confirmModal) {
        return;
    }

    confirmModal.hidden = true;
    confirmModal.setAttribute('aria-hidden', 'true');
    pendingForm = null;
}

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.confirmed === 'true') {
            return;
        }
        event.preventDefault();
        openConfirmModal(form.dataset.confirm || 'Вы уверены?', form);
    });
});

if (confirmModal) {
    confirmModal.querySelectorAll('[data-modal-close]').forEach((el) => {
        el.addEventListener('click', closeConfirmModal);
    });

    confirmModal.querySelector('[data-confirm-accept]')?.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.dataset.confirmed = 'true';
            pendingForm.submit();
        }
        closeConfirmModal();
    });
}

// Динамические строки услуг в профиле дизайнера (PROFILE-01)
const servicesContainer = document.querySelector('[data-services-list]');
const addServiceBtn = document.querySelector('[data-add-service]');

if (servicesContainer && addServiceBtn) {
    addServiceBtn.addEventListener('click', () => {
        const index = servicesContainer.querySelectorAll('.service-row').length;
        const row = document.createElement('div');
        row.className = 'service-row';
        row.innerHTML = `
            <input type="text" name="services[${index}][name]" class="field__input" placeholder="Название услуги" maxlength="120">
            <input type="number" name="services[${index}][price_from]" class="field__input" placeholder="Цена от, ₸" min="0">
            <button type="button" class="btn btn--ghost btn--sm" data-remove-service>Удалить</button>
        `;
        servicesContainer.appendChild(row);
    });

    servicesContainer.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-remove-service]');
        if (btn) {
            btn.closest('.service-row')?.remove();
        }
    });
}

// Drag-and-drop сортировка изображений кейса (PROJECT-02)
const sortableList = document.querySelector('[data-sortable-images]');

if (sortableList) {
    let draggedItem = null;
    const orderUrl = sortableList.dataset.orderUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function persistOrder() {
        if (!orderUrl || !csrfToken) {
            return;
        }

        const order = Array.from(sortableList.querySelectorAll('[data-image-id]')).map((el) => Number(el.dataset.imageId));

        fetch(orderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ order }),
        }).catch(() => {});
    }

    sortableList.addEventListener('dragstart', (event) => {
        const item = event.target.closest('[data-image-id]');
        if (!item) {
            return;
        }
        draggedItem = item;
        item.classList.add('image-item--dragging');
    });

    sortableList.addEventListener('dragend', () => {
        if (draggedItem) {
            draggedItem.classList.remove('image-item--dragging');
            draggedItem = null;
            persistOrder();
        }
    });

    sortableList.addEventListener('dragover', (event) => {
        event.preventDefault();
        const target = event.target.closest('[data-image-id]');
        if (!draggedItem || !target || target === draggedItem) {
            return;
        }

        const rect = target.getBoundingClientRect();
        const before = event.clientX < rect.left + rect.width / 2;
        sortableList.insertBefore(draggedItem, before ? target : target.nextSibling);
    });
}

// Полноэкранная галерея (lightbox) на странице кейса (PROJECT-04)
const lightbox = document.getElementById('gallery-lightbox');
const galleryTriggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));

if (lightbox && galleryTriggers.length > 0) {
    const lightboxImg = lightbox.querySelector('.lightbox__img');
    let currentIndex = 0;

    function showLightbox(index) {
        currentIndex = (index + galleryTriggers.length) % galleryTriggers.length;
        const trigger = galleryTriggers[currentIndex];
        lightboxImg.src = trigger.dataset.lightboxSrc;
        lightboxImg.alt = trigger.dataset.lightboxAlt || '';
        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
    }

    function hideLightbox() {
        lightbox.hidden = true;
        lightbox.setAttribute('aria-hidden', 'true');
    }

    galleryTriggers.forEach((btn, index) => {
        btn.addEventListener('click', () => showLightbox(index));
    });

    lightbox.querySelectorAll('[data-lightbox-close]').forEach((el) => {
        el.addEventListener('click', hideLightbox);
    });

    lightbox.querySelector('[data-lightbox-prev]')?.addEventListener('click', () => showLightbox(currentIndex - 1));
    lightbox.querySelector('[data-lightbox-next]')?.addEventListener('click', () => showLightbox(currentIndex + 1));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeConfirmModal();
            hideLightbox();
        }
        if (!lightbox.hidden && event.key === 'ArrowLeft') {
            showLightbox(currentIndex - 1);
        }
        if (!lightbox.hidden && event.key === 'ArrowRight') {
            showLightbox(currentIndex + 1);
        }
    });
} else {
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeConfirmModal();
        }
    });
}
