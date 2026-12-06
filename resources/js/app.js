import Dropzone from "dropzone";

import { compressImage } from "./image-compressor";

const MAX_UPLOAD_MB = 5;
const MAX_ORIGINAL_MB = 25;

const dropzoneElement = document.querySelector('#dropzone');

if (dropzoneElement) {
	const imagenInput = document.querySelector('[name="imagen"]');

	const dropzone = new Dropzone(dropzoneElement, {
		dictDefaultMessage: `Sube aquí tu imagen (máx. ${MAX_UPLOAD_MB} MB)`,
		dictRemoveFile: 'Borrar Archivo',
		dictFileTooBig: `La imagen pesa {{filesize}} MB y el máximo es {{maxFilesize}} MB.`,
		dictInvalidFileType: 'Solo puedes subir imágenes JPG, PNG, GIF o WEBP.',
		dictMaxFilesExceeded: 'Solo puedes subir una imagen. Borra la actual para cambiarla.',
		dictResponseError: 'No se pudo subir la imagen. Inténtalo de nuevo.',
		acceptedFiles: ".png,.jpg,.jpeg,.gif,.webp",
		addRemoveLinks: true,
		maxFiles: 1,
		uploadMultiple: false,
		maxFilesize: MAX_ORIGINAL_MB,

		// Comprime antes de enviar para no chocar con el límite del servidor.
		transformFile: function(file, done) {
			compressImage(file).then(done).catch(() => done(file));
		},

		init: function() {
			if (imagenInput && imagenInput.value.trim()) {
				const imagenPublicada = {};
				imagenPublicada.size = 1234;
				imagenPublicada.name = imagenInput.value;
				this.options.addedfile.call(this, imagenPublicada);
				this.options.thumbnail.call(this, imagenPublicada, `/uploads/${imagenPublicada.name}`);
				imagenPublicada.previewElement.classList.add('dz-success', 'dz-complete');
			}
		}
	});

	dropzone.on('success', function(file, response) {
		if (imagenInput && response && response.imagen) {
			imagenInput.value = response.imagen;
		}
	});

	dropzone.on('removedfile', function() {
		if (imagenInput) {
			imagenInput.value = "";
		}
	});

	dropzone.on('error', function(file, message, xhr) {
		if (imagenInput) {
			imagenInput.value = "";
		}

		const errorElement = file && file.previewElement
			? file.previewElement.querySelector('[data-dz-errormessage]')
			: null;

		if (errorElement) {
			errorElement.textContent = serverValidationMessage(xhr) || message;
		}
	});
}

const perfilForm = document.querySelector('#perfil-form');

if (perfilForm) {
	perfilForm.addEventListener('submit', async function(event) {
		const fileInput = perfilForm.querySelector('input[type="file"][name="imagen"]');
		const file = fileInput && fileInput.files ? fileInput.files[0] : null;

		if (! file) {
			return;
		}

		event.preventDefault();

		const submitButton = perfilForm.querySelector('[type="submit"]');

		if (submitButton) {
			submitButton.disabled = true;
		}

		try {
			const compressed = await compressImage(file);
			const transfer = new DataTransfer();
			transfer.items.add(compressed);
			fileInput.files = transfer.files;
		} catch {
			// Si el navegador no puede comprimir, se envía el archivo original.
		}

		perfilForm.submit();
	});
}

function serverValidationMessage(xhr) {
	if (! xhr || ! xhr.response) {
		return null;
	}

	try {
		const data = JSON.parse(xhr.response);
		const errors = data && data.errors ? data.errors : {};

		for (const messages of Object.values(errors)) {
			if (Array.isArray(messages) && messages.length > 0) {
				return messages[0];
			}
		}
	} catch {
		return null;
	}

	return null;
}
