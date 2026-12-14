import { Controller } from '@hotwired/stimulus';

/*
 * Enlarges project images (main image + gallery) in a native <dialog>.
 * The links point straight at the image, so without JS the image simply opens.
 * Controls: ←/→ arrows, Esc (native), click outside the image.
 */
export default class extends Controller {
    static targets = ['item', 'dialog', 'image', 'counter', 'nav'];

    index = 0;

    open(event) {
        event.preventDefault();
        this.index = Math.max(0, this.itemTargets.indexOf(event.currentTarget));
        this.render();
        this.navTargets.forEach((button) => { button.hidden = this.itemTargets.length < 2; });
        this.dialogTarget.showModal();
    }

    close() {
        this.dialogTarget.close();
    }

    next() {
        this.index = (this.index + 1) % this.itemTargets.length;
        this.render();
    }

    prev() {
        this.index = (this.index - 1 + this.itemTargets.length) % this.itemTargets.length;
        this.render();
    }

    keydown(event) {
        if (event.key === 'ArrowRight') this.next();
        if (event.key === 'ArrowLeft') this.prev();
    }

    // a click on the dark backdrop (outside the image and buttons) closes the dialog
    backdropClose(event) {
        if (event.target === this.dialogTarget) this.close();
    }

    disconnect() {
        if (this.hasDialogTarget && this.dialogTarget.open) this.dialogTarget.close();
    }

    render() {
        const item = this.itemTargets[this.index];
        const thumb = item.querySelector('img');

        this.imageTarget.src = item.href;
        this.imageTarget.alt = thumb?.alt ?? '';
        this.counterTarget.textContent = this.itemTargets.length > 1
            ? `${this.index + 1} / ${this.itemTargets.length}`
            : '';
    }
}
