import * as pdfjsLib from 'pdfjs-dist';
import pdfWorkerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?url';
import pdfRendererUrl from 'pdfjs-dist/build/pdf.renderer.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorkerUrl;
pdfjsLib.GlobalWorkerOptions.rendererSrc = pdfRendererUrl;

async function renderPdfPreview(container) {
    const status = container.querySelector('[data-pdf-preview-status]');
    const pagesContainer = container.querySelector('[data-pdf-preview-pages]');

    try {
        const pdf = await pdfjsLib.getDocument({ url: container.dataset.pdfUrl }).promise;
        const deviceScale = Math.min(window.devicePixelRatio || 1, 2);

        for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber += 1) {
            status.textContent = `Rendering page ${pageNumber} of ${pdf.numPages}…`;

            const page = await pdf.getPage(pageNumber);
            const baseViewport = page.getViewport({ scale: 1 });
            const availableWidth = Math.max(pagesContainer.clientWidth, 280);
            const scale = availableWidth / baseViewport.width;
            const viewport = page.getViewport({ scale: scale * deviceScale });
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d', { alpha: false });

            if (context === null) {
                throw new Error('Canvas rendering is not available in this browser.');
            }

            canvas.width = Math.ceil(viewport.width);
            canvas.height = Math.ceil(viewport.height);
            canvas.setAttribute('role', 'img');
            canvas.setAttribute('aria-label', `PDF page ${pageNumber} of ${pdf.numPages}`);

            const pageContainer = document.createElement('div');
            pageContainer.className = 'pdf-preview-page';
            pageContainer.append(canvas);
            pagesContainer.append(pageContainer);

            const renderTask = page.render({
                canvas,
                canvasContext: context,
                viewport,
            });

            await renderTask.promise;
        }

        status.textContent = `Preview ready · ${pdf.numPages} pages`;
    } catch (error) {
        console.error('Unable to render petition PDF preview.', error);
        status.textContent = 'The PDF preview could not be rendered. Use the download link below to view the document.';
    }
}

document.querySelectorAll('[data-pdf-preview]').forEach((container) => {
    renderPdfPreview(container);
});
