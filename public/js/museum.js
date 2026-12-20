(() => {
    'use strict';

    const dialog = document.getElementById('gallery-dialog');
    const triggers = Array.from(document.querySelectorAll('[data-gallery-open]'));

    if (!dialog || triggers.length === 0 || typeof dialog.showModal !== 'function') {
        return;
    }

    const image = document.getElementById('gallery-dialog-image');
    const caption = document.getElementById('gallery-dialog-caption');
    const credit = document.getElementById('gallery-dialog-credit');
    const sourceLink = document.getElementById('gallery-dialog-source');
    const licenseLink = document.getElementById('gallery-dialog-license');
    const counter = document.getElementById('gallery-dialog-counter');
    const previousButton = dialog.querySelector('[data-gallery-prev]');
    const nextButton = dialog.querySelector('[data-gallery-next]');
    const closeButton = dialog.querySelector('[data-gallery-close]');

    let activeIndex = 0;

    const withWidth = (url, width) => {
        if (!url) return '';
        const separator = url.includes('?') ? '&' : '?';
        return url + separator + 'width=' + width;
    };

    const renderImage = (index) => {
        activeIndex = (index + triggers.length) % triggers.length;
        const trigger = triggers[activeIndex];

        image.src = withWidth(trigger.dataset.galleryImage, 1600);
        image.alt = trigger.dataset.galleryAlt || '';
        caption.textContent = trigger.dataset.galleryCaption || '';
        credit.textContent = trigger.dataset.galleryCredit || '';

        sourceLink.href = trigger.dataset.gallerySource || '#';
        sourceLink.hidden = !trigger.dataset.gallerySource;

        licenseLink.href = trigger.dataset.galleryLicenseUrl || '#';
        licenseLink.textContent = trigger.dataset.galleryLicense || 'الترخيص';
        licenseLink.hidden = !trigger.dataset.galleryLicenseUrl;

        counter.textContent = (activeIndex + 1) + ' / ' + triggers.length;
        previousButton.disabled = triggers.length < 2;
        nextButton.disabled = triggers.length < 2;
    };

    triggers.forEach((trigger, index) => {
        const thumbnail = trigger.querySelector('img');
        if (thumbnail && trigger.dataset.galleryImage) {
            thumbnail.src = withWidth(trigger.dataset.galleryImage, 760);
        }

        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            renderImage(index);
            dialog.showModal();
            closeButton.focus();
        });
    });

    previousButton.addEventListener('click', () => renderImage(activeIndex - 1));
    nextButton.addEventListener('click', () => renderImage(activeIndex + 1));
    closeButton.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            renderImage(activeIndex + 1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            renderImage(activeIndex - 1);
        }
    });
})();
