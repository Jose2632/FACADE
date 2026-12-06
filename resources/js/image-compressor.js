const MAX_DIMENSION = 2000;
const JPEG_QUALITY = 0.85;
const SKIP_BELOW_BYTES = 1024 * 1024;

/**
 * Reduce el peso de una imagen en el navegador antes de subirla.
 * Devuelve el archivo original si no es una imagen, si es un GIF
 * (para no perder la animación) o si la compresión no gana nada.
 */
export async function compressImage(file, { maxDimension = MAX_DIMENSION, quality = JPEG_QUALITY } = {}) {
	if (! file.type.startsWith('image/') || file.type === 'image/gif') {
		return file;
	}

	if (file.size <= SKIP_BELOW_BYTES) {
		return file;
	}

	let bitmap;

	try {
		bitmap = await decodeImage(file);
	} catch {
		return file;
	}

	const largestSide = Math.max(bitmap.width, bitmap.height);
	const scale = Math.min(1, maxDimension / largestSide);
	const width = Math.max(1, Math.round(bitmap.width * scale));
	const height = Math.max(1, Math.round(bitmap.height * scale));

	const canvas = document.createElement('canvas');
	canvas.width = width;
	canvas.height = height;

	const context = canvas.getContext('2d');

	// Fondo blanco por si el original es PNG con transparencia.
	context.fillStyle = '#ffffff';
	context.fillRect(0, 0, width, height);
	context.drawImage(bitmap, 0, 0, width, height);

	if (typeof bitmap.close === 'function') {
		bitmap.close();
	}

	const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', quality));

	if (! blob || blob.size >= file.size) {
		return file;
	}

	return new File([blob], renameToJpg(file.name), {
		type: 'image/jpeg',
		lastModified: file.lastModified,
	});
}

async function decodeImage(file) {
	if (typeof createImageBitmap === 'function') {
		try {
			return await createImageBitmap(file, { imageOrientation: 'from-image' });
		} catch {
			return await createImageBitmap(file);
		}
	}

	return await new Promise((resolve, reject) => {
		const image = new Image();
		const objectUrl = URL.createObjectURL(file);

		image.onload = () => {
			URL.revokeObjectURL(objectUrl);
			resolve(image);
		};
		image.onerror = () => {
			URL.revokeObjectURL(objectUrl);
			reject(new Error('No se pudo leer la imagen'));
		};
		image.src = objectUrl;
	});
}

function renameToJpg(name) {
	const baseName = name.includes('.') ? name.slice(0, name.lastIndexOf('.')) : name;

	return `${baseName}.jpg`;
}
