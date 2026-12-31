class KuulaTour extends HTMLElement {
    connectedCallback() {
        this.lifecycle = new AbortController();
        const { signal } = this.lifecycle;
        const fullscreen = this.querySelector('[data-kuula-fullscreen]');
        const label = fullscreen.querySelector('span');
        const enterLabel = label.textContent;

        fullscreen.addEventListener('click', async (event) => {
            if (!document.fullscreenEnabled) return;
            event.preventDefault();

            try {
                if (document.fullscreenElement === this) await document.exitFullscreen();
                else await this.requestFullscreen();
            } catch {
                window.open(fullscreen.href, '_blank', 'noopener,noreferrer');
            }
        }, { signal });

        document.addEventListener('fullscreenchange', () => {
            label.textContent = document.fullscreenElement === this ? fullscreen.dataset.exitLabel : enterLabel;
        }, { signal });
    }

    disconnectedCallback() {
        this.lifecycle.abort();
    }
}

customElements.define('kuula-tour', KuulaTour);
